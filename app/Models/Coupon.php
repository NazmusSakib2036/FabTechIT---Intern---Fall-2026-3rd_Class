<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'min_order_amount',
        'max_uses',
        'used_count',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function validationError(float $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'This coupon code is no longer active.';
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'This coupon code has expired.';
        }

        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return 'This coupon has reached its usage limit.';
        }

        if ($subtotal < (float) $this->min_order_amount) {
            return 'Minimum order of ' . number_format((float) $this->min_order_amount, 2) . ' required for this coupon.';
        }

        return null;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($this->validationError($subtotal) !== null) {
            return 0.0;
        }

        if ($this->type === 'percentage') {
            $discount = round($subtotal * ((float) $this->value / 100), 2);
        } else {
            $discount = round((float) $this->value, 2);
        }

        return min($discount, $subtotal);
    }
}
