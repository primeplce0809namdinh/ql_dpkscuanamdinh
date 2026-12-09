<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\User;
use App\Services\VietQrPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    /**
     * Receive real-time incoming bank transfer notifications from SePay.
     */
    public function sepay(Request $request, VietQrPaymentService $paymentService): JsonResponse
    {
        $configuredSecret = trim((string) config('services.sepay.webhook_secret', ''));
        if ($configuredSecret !== '') {
            $providedSecret = $this->extractWebhookSecret($request);
            if ($providedSecret === '' || ! hash_equals($configuredSecret, $providedSecret)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized webhook request.',
                ], 401);
            }
        }

        $transferType = strtolower((string) $request->input('transferType', 'in'));
        if ($transferType !== 'in') {
            return response()->json([
                'success' => true,
                'ignored' => true,
                'reason' => 'outgoing_transfer',
            ]);
        }

        $amount = (float) ($request->input('transferAmount') ?? $request->input('amount_in') ?? $request->input('amount') ?? 0);
        $content = (string) ($request->input('content') ?? $request->input('transaction_content') ?? $request->input('description') ?? '');
        $codeHint = (string) $request->input('code', '');

        $reservationId = $paymentService->extractReservationIdFromContent($codeHint)
            ?? $paymentService->extractReservationIdFromContent($content);

        if (! $reservationId) {
            return response()->json([
                'success' => true,
                'ignored' => true,
                'reason' => 'reservation_code_not_found',
            ]);
        }

        $rawRef = trim((string) ($request->input('referenceCode') ?? $request->input('id') ?? ''));
        $referenceCode = $rawRef !== ''
            ? 'SEPAY_'.$rawRef
            : 'SEPAY_'.substr(sha1($content.'|'.$amount.'|'.(string) $request->input('transactionDate', '')), 0, 16);

        $result = $paymentService->recordIncomingTransfer(
            $reservationId,
            $amount,
            $referenceCode,
            'Chuyển khoản VietQR (SePay)'
        );

        return response()->json([
            'success' => true,
            'reservation_id' => $reservationId,
            'recorded' => $result['recorded'],
            'duplicate' => $result['duplicate'],
            'reason' => $result['reason'] ?? null,
        ]);
    }

    /**
     * Check live payment status for a customer's reservation (DB + optional SePay API sync).
     */
    public function status(Request $request, int $id, VietQrPaymentService $paymentService): JsonResponse
    {
        $reservation = Reservation::with(['invoices.payments', 'guest'])->findOrFail($id);
        $user = auth()->user();

        if (! $user || (! $user->isAdmin() && ! $this->userOwnsReservation($user, $reservation))) {
            abort(403, 'Bạn không có quyền xem trạng thái thanh toán của đơn này.');
        }

        if (! $paymentService->isReservationPaid($reservation) && $request->boolean('sync', true)) {
            $paymentService->verifyWithSepayApiIfConfigured($reservation);
            $reservation->refresh()->load('invoices.payments');
        }

        $invoice = $reservation->invoices->first();
        $paidAmount = (float) ($invoice?->payments->sum('amount') ?? 0);
        $grossTotal = (float) ($invoice?->gross_total ?? 0);
        $latestPayment = $invoice?->payments->sortByDesc('id')->first();
        $isPaid = $paymentService->isReservationPaid($reservation);
        $payAmount = $reservation->deposit > 0
            ? (float) $reservation->deposit
            : ($grossTotal > 0 ? round($grossTotal * 0.2) : 0.0);

        return response()->json([
            'reservation_id' => $reservation->id,
            'paid' => $isPaid,
            'fully_paid' => $invoice?->status === 'Paid',
            'reservation_status' => $reservation->status,
            'invoice_status' => $invoice?->status ?? 'Unpaid',
            'paid_amount' => $paidAmount,
            'gross_total' => $grossTotal,
            'latest_reference' => $latestPayment?->reference_code,
            'transfer_code' => $paymentService->buildTransferCode($reservation->id),
            'qr_url' => $paymentService->buildQrImageUrl($reservation->id, $payAmount),
            'sepay_api_enabled' => trim((string) config('services.sepay.api_token', '')) !== '',
        ]);
    }

    /**
     * Extract secret token from Authorization header (`Apikey ...` / `Bearer ...`) or X-SePay-Secret.
     */
    private function extractWebhookSecret(Request $request): string
    {
        $header = trim((string) $request->header('Authorization', ''));
        if (preg_match('/^(?:Apikey|Bearer)\s+(.+)$/i', $header, $matches)) {
            return trim($matches[1]);
        }

        $altHeader = trim((string) $request->header('X-SePay-Secret', ''));
        if ($altHeader !== '') {
            return $altHeader;
        }

        return '';
    }

    /**
     * Verify whether the authenticated user owns the target reservation.
     */
    private function userOwnsReservation(User $user, Reservation $reservation): bool
    {
        if ((int) $reservation->user_id === (int) $user->id) {
            return true;
        }

        return $reservation->guest && strcasecmp((string) $reservation->guest->email, (string) $user->email) === 0;
    }
}
