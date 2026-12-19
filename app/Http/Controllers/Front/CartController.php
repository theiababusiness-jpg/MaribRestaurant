<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Option;
use App\Models\Order;
use App\Models\Product;
use App\Support\ContactInfo;
use App\Support\FrontLang;
use App\Services\Orders\CouponService;
use App\Support\SeoData;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CartController extends Controller
{
    public function index(CouponService $coupons)
    {
        $siteConfig = SiteSettings::current();

        if (($siteConfig?->ordering_mode ?? 'full') === 'whatsapp_only') {
            return redirect()->route('menu.index');
        }

        $cart = $this->enrichCartImages(session()->get('cart', []));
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
            'image_path' => $product->image_path,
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

    /**
     * Fill in product images for cart lines created before images were
     * stored in the session cart (or when the image later changed).
     */
    protected function enrichCartImages(array $cart): array
    {
        $missingIds = collect($cart)
            ->filter(fn ($item) => empty($item['image_path']) && ! empty($item['product_id']))
            ->pluck('product_id')
            ->unique()
            ->values();

        if ($missingIds->isEmpty()) {
            return $cart;
        }

        try {
            $images = Product::query()
                ->whereIn('id', $missingIds)
                ->pluck('image_path', 'id');
        } catch (Throwable) {
            return $cart;
        }

        foreach ($cart as &$item) {
            $productId = $item['product_id'] ?? null;

            if (empty($item['image_path']) && $productId && $images->has($productId)) {
                $item['image_path'] = $images->get($productId);
            }
        }
        unset($item);

        return $cart;
    }

    public function sheet()
    {
        $cart = $this->enrichCartImages(session()->get('cart', []));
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

    protected function formatMoney(float $value): string
    {
        $formatted = number_format($value, 2);

        if (str_ends_with($formatted, '.00')) {
            $formatted = substr($formatted, 0, -3);
        } elseif (str_ends_with($formatted, '0')) {
            $formatted = rtrim(rtrim($formatted, '0'), '.');
        }

        return $formatted;
    }

    /**
     * WhatsApp order message in the standard restaurant format:
     *
     *   مطاعم مأرب
     *   نوع الطلب: توصيل
     *
     *   • 1× بازيلاء بيض — 12 ريال
     *   • 1× عدس بيض — 11 ريال
     *
     *   الإجمالي: 23 ريال
     */
    protected function composeWhatsAppMessage(array $cart, float $total, string $fulfillment = 'pickup'): string
    {
        $settings = SiteSettings::current();
        $siteName = FrontLang::db($settings?->site_name, $settings?->site_name_en)
            ?: FrontLang::t('مطاعم مأرب', 'Marib Restaurant');
        $currency = $this->currencyLabel();
        $typeLabel = $fulfillment === 'delivery'
            ? FrontLang::t('توصيل', 'Delivery')
            : FrontLang::t('من المحل', 'Pickup');

        $lines = [
            $siteName,
            FrontLang::t('نوع الطلب', 'Order type').': '.$typeLabel,
            '',
        ];

        foreach ($cart as $item) {
            $line = '• '.(int) ($item['qty'] ?? 1).'× '
                .FrontLang::db($item['name'] ?? '', $item['name_en'] ?? null)
                .' — '.$this->formatMoney((float) ($item['final_price'] ?? 0)).' '.$currency;

            $options = collect($item['options'] ?? [])
                ->map(fn ($option) => FrontLang::db($option['name'] ?? '', $option['name_en'] ?? null))
                ->filter()
                ->implode('، ');

            if ($options !== '') {
                $line .= ' ('.$options.')';
            }

            $lines[] = $line;
        }

        $lines[] = '';
        $lines[] = FrontLang::t('الإجمالي', 'Total').': '.$this->formatMoney($total).' '.$currency;

        return implode("\n", $lines);
    }

    protected function composeWhatsAppUrl(array $cart, float $total, ?string $orderCode = null, string $fulfillment = 'pickup'): string
    {
        return 'https://wa.me/'.ContactInfo::orderWhatsAppDigits()
            .'?text='.rawurlencode($this->composeWhatsAppMessage($cart, $total, $fulfillment));
    }

    /**
     * WhatsApp-only checkout: registers the cart as a real order in the
     * admin panel, clears the cart, then sends the customer to WhatsApp
     * with the order text (including the order code). Works via AJAX
     * (JSON, stays on site) or a plain form post (redirects to wa.me).
     */
    public function submitWhatsAppOrder(Request $request)
    {
        $settings = SiteSettings::current();
        $isAjax = $request->ajax() || $request->wantsJson();

        if (($settings?->ordering_mode ?? 'full') !== 'whatsapp_only') {
            $message = FrontLang::t('وضع الطلب عبر واتساب غير مفعّل حاليًا.', 'WhatsApp ordering mode is not active right now.');

            return $isAjax
                ? response()->json(['success' => false, 'message' => $message], 422)
                : redirect()->route('menu.index')->withErrors(['cart' => $message]);
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            $message = FrontLang::t('السلة فارغة، أضف منتجات أولًا.', 'Your cart is empty. Add items first.');

            return $isAjax
                ? response()->json(['success' => false, 'message' => $message], 422)
                : redirect()->route('menu.index')->withErrors(['cart' => $message]);
        }

        $data = $request->validate([
            'fulfillment_method' => ['required', 'in:pickup,delivery'],
        ], [
            'fulfillment_method.required' => FrontLang::t('اختر نوع الطلب أولًا: توصيل أو من المحل.', 'Please choose the order type first: delivery or pickup.'),
            'fulfillment_method.in' => FrontLang::t('نوع الطلب غير صحيح.', 'Invalid order type.'),
        ]);

        $fulfillmentMethod = $data['fulfillment_method'];

        $total = $this->cartTotal($cart);
        $user = $request->user();

        $branch = null;
        if (Schema::hasTable('branches')) {
            try {
                $branch = Branch::query()->active()->orderBy('sort_order')->orderBy('id')->first();
            } catch (Throwable) {
                $branch = null;
            }
        }

        $orderData = [
            'code' => 'MB-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'customer_name' => $user?->name ?: FrontLang::t('عميل واتساب', 'WhatsApp customer'),
            'customer_phone' => $user?->phone ?: '',
            'customer_address' => '',
            'notes' => FrontLang::t('طلب أُرسل عبر واتساب من الموقع', 'Order sent via WhatsApp from the website'),
            'total' => $total,
            'status' => 'pending',
        ];

        if (Schema::hasColumn('orders', 'source')) {
            $orderData['source'] = 'whatsapp';
        }

        if (Schema::hasColumn('orders', 'branch_id') && $branch) {
            $orderData['branch_id'] = $branch->id;
        }

        if (Schema::hasColumn('orders', 'items_subtotal')) {
            $orderData['items_subtotal'] = $total;
        }

        if (Schema::hasColumn('orders', 'delivery_fee')) {
            $orderData['delivery_fee'] = 0;
        }

        if (Schema::hasColumn('orders', 'fulfillment_method')) {
            $orderData['fulfillment_method'] = $fulfillmentMethod;
        }

        if (Schema::hasColumn('orders', 'payment_method')) {
            $orderData['payment_method'] = 'whatsapp';
        }

        if (Schema::hasColumn('orders', 'payment_provider')) {
            $orderData['payment_provider'] = 'whatsapp';
        }

        if (Schema::hasColumn('orders', 'payment_status')) {
            $orderData['payment_status'] = 'unpaid';
        }

        if (Schema::hasColumn('orders', 'user_id')) {
            $orderData['user_id'] = $user?->id;
        }

        if (Schema::hasColumn('orders', 'discount_amount')) {
            $orderData['discount_amount'] = 0;
        }

        if (Schema::hasColumn('orders', 'is_seen')) {
            $orderData['is_seen'] = false;
        }

        try {
            $order = DB::transaction(function () use ($orderData, $cart) {
                $order = Order::create($orderData);

                $orderItemRows = collect($cart)->map(function (array $item) use ($order) {
                    $qty = max(1, (int) ($item['qty'] ?? 1));
                    $unitPrice = (float) ($item['unit_price'] ?? 0);

                    if ($unitPrice <= 0) {
                        $unitPrice = (float) ($item['final_price'] ?? 0) / $qty;
                    }

                    return [
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'] ?? null,
                        'product_name' => $item['name'] ?? '',
                        'qty' => $qty,
                        'unit_price' => $unitPrice,
                        'line_total' => round($unitPrice * $qty, 2),
                        'options_json' => json_encode($item['options'] ?? [], JSON_UNESCAPED_UNICODE),
                    ];
                })->all();

                $hasCreatedAt = Schema::hasColumn('order_items', 'created_at');
                $hasUpdatedAt = Schema::hasColumn('order_items', 'updated_at');

                if ($hasCreatedAt || $hasUpdatedAt) {
                    $now = now();

                    $orderItemRows = array_map(function (array $row) use ($now, $hasCreatedAt, $hasUpdatedAt) {
                        if ($hasCreatedAt) {
                            $row['created_at'] = $now;
                        }

                        if ($hasUpdatedAt) {
                            $row['updated_at'] = $now;
                        }

                        return $row;
                    }, $orderItemRows);
                }

                if (! empty($orderItemRows)) {
                    DB::table('order_items')->insert($orderItemRows);
                }

                return $order;
            });
        } catch (Throwable $exception) {
            report($exception);

            $message = FrontLang::t('تعذر تسجيل الطلب الآن، حاول مرة أخرى.', 'Could not register your order right now. Please try again.');

            return $isAjax
                ? response()->json(['success' => false, 'message' => $message], 500)
                : back()->withErrors(['cart' => $message]);
        }

        // Order is safely stored in the admin panel: clear the cart now.
        session()->forget('cart');
        session()->forget('coupon_code');

        $sendUrl = $this->composeWhatsAppUrl($cart, $total, $order->code, $fulfillmentMethod);
        $message = FrontLang::t('تم تسجيل طلبك وإرساله إلى المطعم.', 'Your order was registered and sent to the restaurant.');

        if ($isAjax) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'order_code' => $order->code,
                'send_url' => $sendUrl,
                'cart_count' => 0,
                'cart_total' => 0,
                'cart_total_label' => $this->cartTotalLabel([]),
            ]);
        }

        return redirect()->away($sendUrl);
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
