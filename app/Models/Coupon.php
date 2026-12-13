<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'min_order_amount', 'starts_at', 'ends_at',
        'max_uses', 'per_customer_limit', 'used_count', 'is_active',
        'first_order_only', 'applicable_product_ids', 'applicable_category_ids', 'applicable_branch_ids',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'first_order_only' => 'boolean',
        'applicable_product_ids' => 'array',
        'applicable_category_ids' => 'array',
        'applicable_branch_ids' => 'array',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function isCurrentlyValid(): bool
    {
        $now = now();

        return $this->is_active
            && (! $this->starts_at || $this->starts_at->lte($now))
            && (! $this->ends_at || $this->ends_at->gte($now))
            && (! $this->max_uses || $this->used_count < $this->max_uses);
    }
}
