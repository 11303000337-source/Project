<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class DiscountHelper
{
    public static function getActiveDiscount(): ?object
    {
        $now = now();

        return DB::table('discounts')
            ->where('is_active', 1)
            ->where(function ($query) use ($now) {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->orderByDesc('updated_at')
            ->first();
    }

    public static function calculate(?float $price, ?object $discount): array
    {
        $original = round(max(0, (float) $price), 2);

        if (!$discount || $original <= 0) {
            return [
                'original_price' => $original,
                'final_price' => $original,
                'discount_amount' => 0.0,
                'has_discount' => false,
            ];
        }

        $discountAmount = 0.0;

        if (($discount->type ?? null) === 'percent') {
            $percent = (float) ($discount->value ?? 0);
            $percent = max(0.0, min(100.0, $percent));
            $discountAmount = round($original * ($percent / 100), 2);
        } elseif (($discount->type ?? null) === 'fixed') {
            $discountAmount = round(max(0.0, (float) ($discount->value ?? 0)), 2);
        }

        $final = round(max(0, $original - $discountAmount), 2);

        return [
            'original_price' => $original,
            'final_price' => $final,
            'discount_amount' => round($original - $final, 2),
            'has_discount' => $final < $original,
        ];
    }

    public static function decorateItem(object $item, ?object $discount): object
    {
        $pricing = self::calculate((float) ($item->price ?? 0), $discount);

        $item->original_price = $pricing['original_price'];
        $item->final_price = $pricing['final_price'];
        $item->discount_amount = $pricing['discount_amount'];
        $item->has_discount = $pricing['has_discount'];

        return $item;
    }
}
