<?php

namespace App\Services;

use App\Models\RoomType;

class PromoCodeService
{
    /**
     * Get the complete catalog of hotel promo codes.
     *
     * @return array<string, array{
     *     code: string,
     *     title: string,
     *     badge: string,
     *     type: string,
     *     value: float,
     *     min_nights: int,
     *     min_amount: float,
     *     max_discount: ?float,
     *     condition_text: string,
     *     desc: string,
     *     color: string,
     *     bg: string,
     *     border: string
     * }>
     */
    public function getCatalog(): array
    {
        return [
            'EARLYBIRD' => [
                'code' => 'EARLYBIRD',
                'title' => 'Đặt Sớm Giá Tốt',
                'badge' => 'Giảm 15%',
                'type' => 'percent',
                'value' => 15.0,
                'min_nights' => 1,
                'min_amount' => 0.0,
                'max_discount' => null,
                'condition_text' => 'Mọi đơn đặt phòng',
                'desc' => 'Giảm 15% tiền phòng cho mọi hạng phòng.',
                'color' => '#047857',
                'bg' => '#ecfdf5',
                'border' => '#a7f3d0',
            ],
            'SWEETLOVE' => [
                'code' => 'SWEETLOVE',
                'title' => 'Gói Lãng Mạn Cặp Đôi',
                'badge' => 'Giảm 10% + Quà',
                'type' => 'percent',
                'value' => 10.0,
                'min_nights' => 1,
                'min_amount' => 0.0,
                'max_discount' => null,
                'condition_text' => 'Tặng trà chiều & setup',
                'desc' => 'Giảm 10% tiền phòng kèm set trà chiều & setup phòng cặp đôi.',
                'color' => '#be185d',
                'bg' => '#fdf2f8',
                'border' => '#fbcfe8',
            ],
            'SUMMER20' => [
                'code' => 'SUMMER20',
                'title' => 'Ưu Đãi Nghỉ Dưỡng Hè',
                'badge' => 'Giảm 20%',
                'type' => 'percent',
                'value' => 20.0,
                'min_nights' => 3,
                'min_amount' => 0.0,
                'max_discount' => null,
                'condition_text' => 'Từ 3 đêm trở lên',
                'desc' => 'Giảm 20% tiền phòng cho kỳ nghỉ từ 3 đêm trở lên.',
                'color' => '#1d4ed8',
                'bg' => '#eff6ff',
                'border' => '#bfdbfe',
            ],
            'WELCOME10' => [
                'code' => 'WELCOME10',
                'title' => 'Chào Khách Hàng Mới',
                'badge' => 'Giảm 10%',
                'type' => 'percent',
                'value' => 10.0,
                'min_nights' => 1,
                'min_amount' => 0.0,
                'max_discount' => 1000000.0,
                'condition_text' => 'Giảm tối đa 1.000.000đ',
                'desc' => 'Giảm 10% tiền phòng (tối đa 1.000.000đ) cho mọi đơn đặt.',
                'color' => '#6d28d9',
                'bg' => '#f5f3ff',
                'border' => '#ddd6fe',
            ],
            'VIP200K' => [
                'code' => 'VIP200K',
                'title' => 'Ưu Đãi Trực Tiếp 200K',
                'badge' => 'Giảm 200.000đ',
                'type' => 'fixed',
                'value' => 200000.0,
                'min_nights' => 1,
                'min_amount' => 1000000.0,
                'max_discount' => null,
                'condition_text' => 'Đơn phòng từ 1.000.000đ',
                'desc' => 'Giảm thẳng 200.000đ cho đơn phòng từ 1.000.000đ trở lên.',
                'color' => '#b45309',
                'bg' => '#fffbeb',
                'border' => '#fde68a',
            ],
        ];
    }

    /**
     * Get suggested promo codes ordered with the room's recommended code first.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getSuggestionsForRoom(?RoomType $roomType = null): array
    {
        $catalog = $this->getCatalog();
        $recommendedCode = $roomType ? strtoupper((string) ($roomType->voucher['code'] ?? '')) : '';

        $suggestions = [];
        foreach ($catalog as $code => $item) {
            $item['is_recommended'] = $recommendedCode !== '' && $code === $recommendedCode;
            $suggestions[] = $item;
        }

        usort($suggestions, static function (array $a, array $b): int {
            return ($b['is_recommended'] ? 1 : 0) <=> ($a['is_recommended'] ? 1 : 0);
        });

        return $suggestions;
    }

    /**
     * Validate and calculate discount for a promo code against a booking's room charge and nights.
     *
     * @return array{
     *     valid: bool,
     *     code: ?string,
     *     discount_amount: float,
     *     message: string,
     *     promo: ?array<string, mixed>
     * }
     */
    public function evaluate(?string $rawCode, float $roomCharge, int $numberOfDays = 1): array
    {
        $code = strtoupper(trim((string) $rawCode));

        if ($code === '') {
            return [
                'valid' => false,
                'code' => null,
                'discount_amount' => 0.0,
                'message' => 'Vui lòng nhập mã giảm giá.',
                'promo' => null,
            ];
        }

        $catalog = $this->getCatalog();
        if (! isset($catalog[$code])) {
            return [
                'valid' => false,
                'code' => $code,
                'discount_amount' => 0.0,
                'message' => "Mã giảm giá \"{$code}\" không hợp lệ hoặc không tồn tại.",
                'promo' => null,
            ];
        }

        $promo = $catalog[$code];
        $days = max(1, $numberOfDays);
        $charge = max(0.0, $roomCharge);

        if ($days < $promo['min_nights']) {
            return [
                'valid' => false,
                'code' => $code,
                'discount_amount' => 0.0,
                'message' => "Mã {$code} chỉ áp dụng cho kỳ nghỉ từ {$promo['min_nights']} đêm trở lên (hiện chọn {$days} đêm).",
                'promo' => $promo,
            ];
        }

        if ($charge < $promo['min_amount']) {
            $minFormatted = number_format($promo['min_amount'], 0, ',', '.');

            return [
                'valid' => false,
                'code' => $code,
                'discount_amount' => 0.0,
                'message' => "Mã {$code} chỉ áp dụng cho tiền phòng từ {$minFormatted}đ trở lên.",
                'promo' => $promo,
            ];
        }

        if ($promo['type'] === 'percent') {
            $discount = round($charge * ($promo['value'] / 100));
            if ($promo['max_discount'] !== null) {
                $discount = min($discount, (float) $promo['max_discount']);
            }
        } else {
            $discount = (float) $promo['value'];
        }

        $discount = max(0.0, min($charge, round($discount)));
        $discountFormatted = number_format($discount, 0, ',', '.');

        return [
            'valid' => true,
            'code' => $code,
            'discount_amount' => $discount,
            'message' => "Đã áp dụng mã {$code} ({$promo['badge']}) — Tiết kiệm {$discountFormatted}đ.",
            'promo' => $promo,
        ];
    }

    /**
     * Parse one or multiple promo codes from a comma/whitespace-separated string or array.
     *
     * @param  string|array<int, string>|null  $rawCodes
     * @return array<int, string>
     */
    public function parseCodes(string|array|null $rawCodes): array
    {
        if (is_array($rawCodes)) {
            $tokens = $rawCodes;
        } else {
            $tokens = preg_split('/[,;\s]+/', (string) $rawCodes, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        }

        $unique = [];
        foreach ($tokens as $token) {
            $clean = strtoupper(trim((string) $token));
            if ($clean !== '' && ! in_array($clean, $unique, true)) {
                $unique[] = $clean;
            }
        }

        return $unique;
    }

    /**
     * Validate and stack multiple distinct promo codes against a booking's room charge and nights.
     *
     * @param  string|array<int, string>|null  $rawCodes
     * @return array{
     *     valid: bool,
     *     code: ?string,
     *     codes: array<int, string>,
     *     discount_amount: float,
     *     message: string,
     *     promo: ?array<string, mixed>,
     *     items: array<int, array{code: string, title: string, badge: string, discount_amount: float}>
     * }
     */
    public function evaluateMultiple(string|array|null $rawCodes, float $roomCharge, int $numberOfDays = 1): array
    {
        $codes = $this->parseCodes($rawCodes);

        if (empty($codes)) {
            return [
                'valid' => false,
                'code' => null,
                'codes' => [],
                'discount_amount' => 0.0,
                'message' => 'Vui lòng nhập mã giảm giá.',
                'promo' => null,
                'items' => [],
            ];
        }

        if (count($codes) === 1) {
            $single = $this->evaluate($codes[0], $roomCharge, $numberOfDays);

            return [
                'valid' => $single['valid'],
                'code' => $single['code'],
                'codes' => $single['valid'] ? [$codes[0]] : [],
                'discount_amount' => $single['discount_amount'],
                'message' => $single['message'],
                'promo' => $single['promo'],
                'items' => $single['valid'] && $single['promo'] ? [[
                    'code' => (string) $single['code'],
                    'title' => (string) ($single['promo']['title'] ?? $single['code']),
                    'badge' => (string) ($single['promo']['badge'] ?? ''),
                    'discount_amount' => $single['discount_amount'],
                ]] : [],
            ];
        }

        $items = [];
        $totalDiscount = 0.0;
        $firstPromo = null;

        foreach ($codes as $code) {
            $eval = $this->evaluate($code, $roomCharge, $numberOfDays);
            if (! $eval['valid']) {
                return [
                    'valid' => false,
                    'code' => implode(', ', $codes),
                    'codes' => $codes,
                    'discount_amount' => 0.0,
                    'message' => $eval['message'],
                    'promo' => $eval['promo'],
                    'items' => [],
                ];
            }

            if ($firstPromo === null) {
                $firstPromo = $eval['promo'];
            }

            $totalDiscount += (float) $eval['discount_amount'];
            $items[] = [
                'code' => (string) $eval['code'],
                'title' => (string) ($eval['promo']['title'] ?? $eval['code']),
                'badge' => (string) ($eval['promo']['badge'] ?? ''),
                'discount_amount' => (float) $eval['discount_amount'],
            ];
        }

        $cappedDiscount = max(0.0, min(max(0.0, $roomCharge), round($totalDiscount)));
        $joinedCodes = implode(', ', $codes);
        $discountFormatted = number_format($cappedDiscount, 0, ',', '.');

        return [
            'valid' => true,
            'code' => $joinedCodes,
            'codes' => $codes,
            'discount_amount' => $cappedDiscount,
            'message' => 'Đã áp dụng '.count($codes).' mã giảm giá ('.implode(' + ', $codes).") — Tổng tiết kiệm {$discountFormatted}đ.",
            'promo' => $firstPromo,
            'items' => $items,
        ];
    }
}
