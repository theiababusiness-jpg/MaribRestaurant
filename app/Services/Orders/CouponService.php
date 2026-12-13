<?php

namespace App\Services\Orders;

use App\Models\Coupon;
use App\Models\Order;
use App\Support\FrontLang;
use App\Support\SiteSettings;
use Illuminate\Validation\ValidationException;

class CouponService
{
    /**
     * @return array{0: Coupon, 1: float} [coupon, discount]
     */
    public function resolve(string $code, float $subtotal, array $normalizedCart, ?int $branchId, ?int $userId, ?string $phone): array
    {
        $settings = SiteSettings::current();

        if ($settings && !($settings->enable_coupons ?? false)) {
            throw ValidationException::withMessages([
                'coupon' => FrontLang::t('الكوبونات غير مفعّلة حاليًا.', 'Coupons are currently disabled.'),
            ]);
        }

        $coupon = Coupon::query()
            ->where('code', strtoupper(trim($code)))
            ->first();

        if (! $coupon || ! $coupon->isCurrentlyValid()) {
            throw ValidationException::withMessages([
                'coupon' => FrontLang::t('كود الكوبون غير صالح أو منتهٍ.', 'This coupon code is invalid or expired.'),
            ]);
        }

        if ($coupon->applicable_branch_ids && $branchId && ! in_array($branchId, $coupon->applicable_branch_ids, true)) {
            throw ValidationException::withMessages([
                'coupon' => FrontLang::t('هذا الكوبون لا ينطبق على الفرع المختار.', 'This coupon does not apply to the selected branch.'),
            ]);
        }

        $eligible = $this->eligibleSubtotal($coupon, $normalizedCart);

        if ($eligible <= 0) {
            throw ValidationException::withMessages([
                'coupon' => FrontLang::t('هذا الكوبون لا ينطبق على منتجات السلة.', 'This coupon does not apply to the items in your cart.'),
            ]);
        }

        if ($coupon->min_order_amount !== null && $subtotal < (float) $coupon->min_order_amount) {
            throw ValidationException::withMessages([
                'coupon' => FrontLang::t('الحد الأدنى لاستخدام الكوبون هو :amount.', 'The minimum order amount for this coupon is :amount.'),
            ]);
        }

        if ($coupon->first_order_only && ($userId || $phone)) {
            $priorOrders = Order::query()
                ->when($userId, fn ($q) => $q->where('user_id', $userId))
                ->when(! $userId && $phone, fn ($q) => $q->where('customer_phone', $phone))
                ->count();

            if ($priorOrders > 0) {
                throw ValidationException::withMessages([
                    'coupon' => FrontLang::t('هذا الكوبون مخصص للطلب الأول فقط.', 'This coupon is for first orders only.'),
                ]);
            }
        }

        if ($coupon->per_customer_limit && ($userId || $phone)) {
            $usages = $coupon->usages()
                ->when($userId, fn ($q) => $q->where('user_id', $userId))
                ->when(! $userId && $phone, function ($q) use ($phone) {
                    $digits = preg_replace('/\D+/', '', $phone);
                    $q->whereRaw("REPLACE(REPLACE(phone, ' ', ''), '-', '') LIKE ?", ['%'.$digits]);
                })
                ->count();

            if ($usages >= (int) $coupon->per_customer_limit) {
                throw ValidationException::withMessages([
                    'coupon' => FrontLang::t('لقد استخدمت هذا الكوبون من قبل.', 'You have already used this coupon.'),
                ]);
            }
        }

        return [$coupon, $this->discountFor($coupon, $eligible)];
    }

    public function discountFor(Coupon $coupon, float $eligible): float
    {
        $discount = $coupon->type === 'fixed'
            ? (float) $coupon->value
            : $eligible * ((float) $coupon->value / 100);

        return round(min($discount, $eligible), 2);
    }

    public function eligibleSubtotal(Coupon $coupon, array $normalizedCart): float
    {
        $productIds = $coupon->applicable_product_ids ?: [];
        $categoryIds = $coupon->applicable_category_ids ?: [];

        if (! $productIds && ! $categoryIds) {
            return (float) collect($normalizedCart)->sum('line_total');
        }

        if ($productIds) {
            return (float) collect($normalizedCart)
                ->whereIn('product_id', $productIds)
                ->sum('line_total');
        }

        $productIdsInCart = collect($normalizedCart)->pluck('product_id')->filter()->all();
        $matchingProductIds = \App\Models\Product::query()
            ->whereIn('id', $productIdsInCart)
            ->whereIn('category_id', $categoryIds)
            ->pluck('id')
            ->all();

        return (float) collect($normalizedCart)
            ->whereIn('product_id', $matchingProductIds)
            ->sum('line_total');
    }
}
