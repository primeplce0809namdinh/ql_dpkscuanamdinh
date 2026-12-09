<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class VietQrPaymentService
{
    /**
     * Build compact bank transfer code without spaces so mobile banking apps match cleanly.
     */
    public function buildTransferCode(int $reservationId): string
    {
        return 'DPKS'.$reservationId;
    }

    /**
     * Build dynamic VietQR image URL pre-filled with amount and transfer content.
     */
    public function buildQrImageUrl(int $reservationId, float $amount): string
    {
        $bankCode = preg_replace('/[^0-9A-Za-z]/', '', (string) config('services.sepay.bank_code', '970423'));
        $accountNumber = preg_replace('/\s+/', '', (string) config('services.sepay.account_number', '10002046759'));
        $accountName = trim((string) config('services.sepay.account_name', 'LE MINH TUNG'));

        $query = http_build_query([
            'amount' => max(0, (int) round($amount)),
            'addInfo' => $this->buildTransferCode($reservationId),
            'accountName' => $accountName,
        ]);

        return "https://img.vietqr.io/image/{$bankCode}-{$accountNumber}-compact2.jpg?{$query}";
    }

    /**
     * Extract reservation ID from incoming bank transfer memo (e.g., DPKS102 or DPKS 102).
     */
    public function extractReservationIdFromContent(?string $content): ?int
    {
        if (! is_string($content) || trim($content) === '') {
            return null;
        }

        if (preg_match('/DPKS[\s\-_]*0*(\d+)/i', $content, $matches)) {
            $reservationId = (int) $matches[1];

            return $reservationId > 0 ? $reservationId : null;
        }

        return null;
    }

    /**
     * Determine whether a reservation has any recorded transfer or confirmed payment.
     */
    public function isReservationPaid(Reservation $reservation): bool
    {
        $invoice = $reservation->invoices->first();
        $totalPaid = (float) ($invoice?->payments?->sum('amount') ?? 0);

        return $totalPaid > 0
            || in_array($invoice?->status, ['Partial', 'Paid'], true)
            || in_array($reservation->status, ['Confirmed', 'Checked-in', 'Checked-out'], true);
    }

    /**
     * Persist a verified incoming bank transfer idempotently and promote pending bookings.
     *
     * @return array{recorded: bool, duplicate: bool, paid: bool, reason?: string, invoice_status?: string, total_paid?: float, reservation_status?: string}
     */
    public function recordIncomingTransfer(
        int $reservationId,
        float $amount,
        string $referenceCode,
        string $paymentMethod = 'Chuyển khoản VietQR (SePay)'
    ): array {
        if ($amount <= 0) {
            return [
                'recorded' => false,
                'duplicate' => false,
                'paid' => false,
                'reason' => 'invalid_amount',
            ];
        }

        $cleanReference = trim($referenceCode);
        if ($cleanReference === '') {
            return [
                'recorded' => false,
                'duplicate' => false,
                'paid' => false,
                'reason' => 'missing_reference',
            ];
        }

        return DB::transaction(function () use ($reservationId, $amount, $cleanReference, $paymentMethod): array {
            if (Payment::where('reference_code', $cleanReference)->exists()) {
                return [
                    'recorded' => false,
                    'duplicate' => true,
                    'paid' => true,
                    'reason' => 'duplicate_reference',
                ];
            }

            $reservation = Reservation::with('invoices')->lockForUpdate()->find($reservationId);
            if (! $reservation) {
                return [
                    'recorded' => false,
                    'duplicate' => false,
                    'paid' => false,
                    'reason' => 'reservation_not_found',
                ];
            }

            if ($reservation->status === 'Canceled') {
                return [
                    'recorded' => false,
                    'duplicate' => false,
                    'paid' => false,
                    'reason' => 'reservation_canceled',
                ];
            }

            $invoice = $reservation->invoices->first();
            if (! $invoice) {
                $invoice = Invoice::create([
                    'reservation_id' => $reservation->id,
                    'room_charge' => $amount,
                    'service_charge' => 0,
                    'discount' => 0,
                    'net_total' => $amount,
                    'gross_total' => $amount,
                    'status' => 'Unpaid',
                ]);
            } else {
                $invoice = Invoice::whereKey($invoice->id)->lockForUpdate()->first();
            }

            Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $amount,
                'payment_method' => $paymentMethod,
                'reference_code' => $cleanReference,
            ]);

            $totalPaid = (float) $invoice->payments()->sum('amount');
            $grossTotal = (float) $invoice->gross_total;

            $invoice->status = ($grossTotal > 0 && $totalPaid >= $grossTotal) ? 'Paid' : 'Partial';
            $invoice->save();

            $reservation->deposit = $totalPaid;
            if ($reservation->status === 'Pending') {
                $reservation->status = 'Confirmed';
            }
            $reservation->save();

            if (Schema::hasTable('notifications') && $reservation->user_id) {
                Notification::create([
                    'user_id' => $reservation->user_id,
                    'reservation_id' => $reservation->id,
                    'type' => 'success',
                    'title' => 'XÁC NHẬN CHUYỂN KHOẢN THÀNH CÔNG!',
                    'message' => '🎉 Hệ thống đã nhận được '.number_format($amount, 0, ',', '.')."đ cho đơn #{$reservation->id} (Mã GD: {$cleanReference}). Phòng của bạn đã được xác nhận!",
                    'action_url' => route('my.bookings'),
                    'is_read' => false,
                ]);
            }

            return [
                'recorded' => true,
                'duplicate' => false,
                'paid' => true,
                'invoice_status' => $invoice->status,
                'total_paid' => $totalPaid,
                'reservation_status' => $reservation->status,
            ];
        });
    }

    /**
     * Poll SePay User API when running locally without a public webhook URL.
     *
     * @return array{checked: bool, recorded: bool, cached?: bool}
     */
    public function verifyWithSepayApiIfConfigured(Reservation $reservation): array
    {
        $apiToken = trim((string) config('services.sepay.api_token', ''));
        if ($apiToken === '') {
            return ['checked' => false, 'recorded' => false];
        }

        $cacheKey = 'sepay_api_sync_reservation_'.$reservation->id;
        if (Cache::has($cacheKey)) {
            return ['checked' => false, 'cached' => true, 'recorded' => false];
        }

        Cache::put($cacheKey, true, now()->addSeconds(5));

        try {
            $response = Http::withToken($apiToken)
                ->acceptJson()
                ->timeout(8)
                ->get('https://my.sepay.vn/userapi/transactions/list', ['limit' => 25]);

            if (! $response->successful()) {
                return ['checked' => false, 'recorded' => false];
            }

            $transactions = $response->json('transactions', []);
            if (! is_array($transactions)) {
                return ['checked' => true, 'recorded' => false];
            }

            foreach ($transactions as $tx) {
                if (! is_array($tx)) {
                    continue;
                }

                $amountIn = (float) ($tx['amount_in'] ?? $tx['transferAmount'] ?? 0);
                if ($amountIn <= 0) {
                    continue;
                }

                $content = (string) ($tx['transaction_content'] ?? $tx['content'] ?? '');
                if ($this->extractReservationIdFromContent($content) !== $reservation->id) {
                    continue;
                }

                $rawRef = trim((string) ($tx['reference_number'] ?? $tx['id'] ?? ''));
                $referenceCode = $rawRef !== ''
                    ? 'SEPAY_'.$rawRef
                    : 'SEPAY_'.substr(sha1($content.'|'.$amountIn.'|'.($tx['transaction_date'] ?? '')), 0, 16);

                $result = $this->recordIncomingTransfer(
                    $reservation->id,
                    $amountIn,
                    $referenceCode,
                    'Chuyển khoản VietQR (SePay API)'
                );

                if ($result['recorded'] || $result['duplicate']) {
                    return ['checked' => true, 'recorded' => true];
                }
            }

            return ['checked' => true, 'recorded' => false];
        } catch (\Throwable) {
            return ['checked' => false, 'recorded' => false];
        }
    }
}
