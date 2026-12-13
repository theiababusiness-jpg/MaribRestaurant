<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Option;
use App\Models\Product;
use App\Support\FrontLang;
use App\Services\Orders\CouponService;
use App\Support\SeoData;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index(CouponService $coupons)
    {
        $siteConfig = SiteSettings::current();

        if (($siteConfig?->ordering_mode ?? 'full') === 'whatsapp_only') {
            return redirect()->route('menu.index');
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('home');
        }

        $total = collect($cart)->sum(fn ($item) => (float) ($item['final_price'] ?? 0));

        $couponCode = session('coupon_code');
        $couponDiscount = 0.0;

        if ($couponCode) {
            try {
                [, $couponDiscount] = $coupons->resolve(
                    $couponCode,
                    $total,
                    $this->normalizeForCoupon($cart),
                    null,
                    auth()->id(),
                    null
                );
            } catch (ValidationException) {
                $couponDiscount = 0.0;
            }
        }

        $seo = SeoData::make([
            'title' => FrontLang::t('السلة | مطاعم مأرب', 'Cart | Marib Restaurant'),
            'description' => FrontLang::t('راجع عناصر السلة قبل إتمام الطلب.', 'Review your cart before checkout.'),
            'robots' => 'noindex,nofollow',
        ]);

        return view('front.cart', compact('cart', 'total', 'seo', 'couponCode', 'couponDiscount'));
    }

    public function add(Request $request)
    {
        $siteConfig = SiteSettings::current();

        if ($siteConfig && !($siteConfig->enable_online_ordering ?? true)) {
            $message = FrontLang::t('الطلب أونلاين متوقف حاليًا، تواصل معنا مباشرة.', 'Online ordering is currently unavailable. Please contact us directly.');

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                    'errors' => ['options' => [$message]],
                ], 422);
            }

            return back()->withErrors(['options' => $message]);
        }

        $product = Product::query()
            ->with(['optionGroups.options'])
            ->findOrFail($request->input('product_id'));

        $qty = max(1, (int) $request->input('qty', 1));
        $selectedOptionIds = collect($request->input('options', []))
            ->merge(
                collect($request->all())->filter(
                    fn ($value, $key) => is_string($key) && str_starts_with($key, 'group_') && filled($value)
                )->values()
            )
            ->map(fn ($value) => (int) $value)
            ->unique()
            ->values();

        $selectedOptions = Option::query()
            ->whereIn('id', $selectedOptionIds)
            ->get()
            ->groupBy('option_group_id');

        foreach ($product->optionGroups as $group) {
            $selectedCount = $selectedOptions->get($group->id, collect())->count();
            $minSelect = max($group->is_required ? 1 : 0, (int) ($group->min_select ?? 0));
            $maxSelect = $group->max_select;

            if ($selectedCount < $minSelect) {
                $message = FrontLang::t(
                    'بعض التخصيصات المطلوبة لم تُحدد بعد.',
                    'Some required customization options are still missing.'
                );

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'message' => $message,
                        'errors' => ['options' => [$message]],
                    ], 422);
                }

                return back()->withErrors([
                    'options' => $message,
                ])->withInput();
            }

            if ($maxSelect !== null && $selectedCount > (int) $maxSelect) {
                $message = FrontLang::t(
                    'تم اختيار عدد خيارات أكبر من المسموح به.',
                    'You selected more options than allowed for one of the groups.'
                );

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'message' => $message,
                        'errors' => ['options' => [$message]],
                    ], 422);
                }

                return back()->withErrors([
                    'options' => $message,
                ])->withInput();
            }
        }

        $flatOptions = $selectedOptions->flatten(1);
        $unitPrice = (float) $product->price + (float) $flatOptions->sum('price_delta');

        $item = [
            'product_id' => $product->id,
            'name' => $product->name,
            'name_en' => $product->name_en,
            'base_price' => (float) $product->price,
            'unit_price' => $unitPrice,
            'final_price' => $unitPrice * $qty,
            'qty' => $qty,
            'options' => $flatOptions->map(fn ($option) => [
                'id' => $option->id,
                'name' => $option->name,
                'name_en' => $option->name_en,
                'price' => (float) $option->price_delta,
            ])->values()->all(),
        ];

        $cart = session()->get('cart', []);
        $cart[] = $item;

        session()->put('cart', $cart);

        $message = FrontLang::t('تمت الإضافة إلى السلة', 'Added to cart successfully.');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => count($cart),
                'cart_total' => $this->cartTotal($cart),
                'cart_total_label' => $this->cartTotalLabel($cart),
            ]);
        }

        return back()->with('success', $message);
    }

    public function applyCoupon(Request $request, CouponService $coupons)
    {
        $data = $request->validate([
            'coupon_code' => ['required', 'string', 'max:50'],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->withErrors(['coupon' => FrontLang::t('السلة فارغة.', 'Your cart is empty.')]);
        }

        $subtotal = collect($cart)->sum(fn ($item) => (float) ($item['final_price'] ?? 0));

        try {
            $coupons->resolve(
                $data['coupon_code'],
                $subtotal,
                $this->normalizeForCoupon($cart),
                null,
                auth()->id(),
                null
            );
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->withInput();
        }

        session()->put('coupon_code', strtoupper(trim($data['coupon_code'])));

        $message = FrontLang::t('تم تطبيق الكوبون.', 'Coupon applied.');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function removeCoupon()
    {
        session()->forget('coupon_code');

        return back()->with('success', FrontLang::t('تمت إزالة الكوبون.', 'Coupon removed.'));
    }

    protected function normalizeForCoupon(array $cart): array
    {
        return collect($cart)->map(function (array $item) {
            return [
                'product_id' => $item['product_id'] ?? null,
                'qty' => max(1, (int) ($item['qty'] ?? 1)),
                'line_total' => round((float) ($item['final_price'] ?? 0), 2),
                'options' => $item['options'] ?? [],
            ];
        })->all();
    }

    public function sheet()
    {
        $cart = session()->get('cart', []);
        $total = $this->cartTotal($cart);

        return response()->json([
            'html' => view('front.partials.cart-sheet-items', ['cart' => $cart])->render(),
            'count' => count($cart),
            'total' => $total,
            'total_label' => $this->cartTotalLabel($cart),
            'send_url' => $this->composeWhatsAppUrl($cart, $total),
        ]);
    }

    protected function cartTotal(array $cart): float
    {
        return round((float) collect($cart)->sum(fn ($item) => (float) ($item['final_price'] ?? 0)), 2);
    }

    protected function currencyLabel(): string
    {
        $settings = SiteSettings::current();

        return FrontLang::db($settings?->currency_symbol_ar, $settings?->currency_symbol_en)
            ?: (FrontLang::get() === 'en' ? ($settings?->currency_code ?: 'SAR') : 'ريال');
    }

    protected function cartTotalLabel(array $cart): string
    {
        return number_format($this->cartTotal($cart), 2).' '.$this->currencyLabel();
    }

    protected function composeWhatsAppUrl(array $cart, float $total): string
    {
        $lines = [FrontLang::t('طلب جديد عبر الموقع', 'New order via website')];
        $currency = $this->currencyLabel();

        foreach ($cart as $item) {
            $line = '• '.FrontLang::db($item['name'] ?? '', $item['name_en'] ?? null)
                .' × '.(int) ($item['qty'] ?? 1)
                .' — '.number_format((float) ($item['final_price'] ?? 0), 2).' '.$currency;

            $options = collect($item['options'] ?? [])
                ->map(fn ($option) => FrontLang::db($option['name'] ?? '', $option['name_en'] ?? null))
                ->filter()
                ->implode('، ');

            if ($options !== '') {
                $line .= ' ('.$options.')';
            }

            $lines[] = $line;
        }

        $lines[] = FrontLang::t('الإجمالي', 'Total').': '.number_format($total, 2).' '.$currency;

        return 'https://wa.me/'.\App\Support\ContactInfo::whatsappDigits().'?text='.rawurlencode(implode("\n", $lines));
    }

    public function remove(Request $request, int $index)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$index])) {
            unset($cart[$index]);
            session()->put('cart', array_values($cart));

            if (empty($cart)) {
                session()->forget('coupon_code');
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            $cart = session()->get('cart', []);

            return response()->json([
                'success' => true,
                'cart_count' => count($cart),
                'cart_total' => $this->cartTotal($cart),
                'cart_total_label' => $this->cartTotalLabel($cart),
            ]);
        }

        return back()->with('success', FrontLang::t('تم حذف العنصر من السلة', 'Item removed from cart.'));
    }

    public function inc(Request $request, int $index)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$index])) {
            $cart[$index]['qty'] = max(1, (int) ($cart[$index]['qty'] ?? 1) + 1);
            $cart[$index]['final_price'] = $this->getUnitPrice($cart[$index]) * $cart[$index]['qty'];
            session()->put('cart', $cart);
        }

        if ($request->ajax() || $request->wantsJson()) {
            $cart = session()->get('cart', []);

            return response()->json([
                'success' => true,
                'cart_count' => count($cart),
                'cart_total' => $this->cartTotal($cart),
                'cart_total_label' => $this->cartTotalLabel($cart),
            ]);
        }

        return back();
    }

    public function dec(Request $request, int $index)
    {
        $cart = session()->get('cart', []);

        if (! isset($cart[$index])) {
            return back();
        }

        $currentQty = max(1, (int) ($cart[$index]['qty'] ?? 1));

        if ($currentQty === 1) {
            unset($cart[$index]);
            session()->put('cart', array_values($cart));

            return back();
        }

        $cart[$index]['qty'] = $currentQty - 1;
        $cart[$index]['final_price'] = $this->getUnitPrice($cart[$index]) * $cart[$index]['qty'];
        session()->put('cart', $cart);

        if ($request->ajax() || $request->wantsJson()) {
            $cart = session()->get('cart', []);

            return response()->json([
                'success' => true,
                'cart_count' => count($cart),
                'cart_total' => $this->cartTotal($cart),
                'cart_total_label' => $this->cartTotalLabel($cart),
            ]);
        }

        return back();
    }

    protected function getUnitPrice(array $item): float
    {
        if (isset($item['unit_price'])) {
            return (float) $item['unit_price'];
        }

        $base = (float) ($item['base_price'] ?? 0);
        $optionsTotal = collect($item['options'] ?? [])->sum(fn ($option) => (float) ($option['price'] ?? 0));

        if ($base + $optionsTotal > 0) {
            return $base + $optionsTotal;
        }

        $qty = max(1, (int) ($item['qty'] ?? 1));

        return (float) ($item['final_price'] ?? 0) / $qty;
    }
}
