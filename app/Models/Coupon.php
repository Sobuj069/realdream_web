<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'expires_at' => 'datetime',
        'status' => 'boolean',
        'value' => 'float',
        'min_order_amount' => 'float',
        'max_discount_amount' => 'float',
    ];

    protected static function booted()
    {
        static::saving(function ($coupon) {
            $coupon->code = strtoupper(trim((string) $coupon->code));
        });
    }

    /**
     * Validate a coupon code against an order subtotal and return discount details.
     */
    public static function validateForSubtotal(string $rawCode, float $subtotal): array
    {
        $code = strtoupper(trim($rawCode));
        if ($code === '') {
            return ['valid' => false, 'message' => 'Please enter a voucher code.', 'discount' => 0, 'coupon' => null];
        }

        $coupon = static::where('code', $code)->first();
        if (!$coupon || !$coupon->status) {
            return ['valid' => false, 'message' => 'Invalid or inactive voucher code.', 'discount' => 0, 'coupon' => null];
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return ['valid' => false, 'message' => 'This voucher code has expired.', 'discount' => 0, 'coupon' => null];
        }

        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return ['valid' => false, 'message' => 'This voucher has reached its usage limit.', 'discount' => 0, 'coupon' => null];
        }

        if ($coupon->min_order_amount > 0 && $subtotal < $coupon->min_order_amount) {
            return [
                'valid' => false,
                'message' => 'Minimum order amount for this voucher is TK ' . number_format($coupon->min_order_amount, 0) . '.',
                'discount' => 0,
                'coupon' => null,
            ];
        }

        if ($coupon->type === 'percent') {
            $discount = ($subtotal * $coupon->value) / 100;
            if ($coupon->max_discount_amount !== null && $coupon->max_discount_amount > 0) {
                $discount = min($discount, $coupon->max_discount_amount);
            }
        } else {
            $discount = $coupon->value;
        }

        $discount = round(min($discount, $subtotal), 2);

        return [
            'valid' => true,
            'message' => 'Voucher applied! You saved TK ' . number_format($discount, 0) . '.',
            'discount' => $discount,
            'code' => $coupon->code,
            'coupon' => $coupon,
        ];
    }
}
