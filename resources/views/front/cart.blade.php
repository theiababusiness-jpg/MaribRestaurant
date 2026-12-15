@extends('layouts.app')

@php
    use App\Support\FrontLang;
@endphp

@section('content')

<h2 class="page-title dark-text">
    {{ FrontLang::t('السلة', 'Cart') }}
</h2>

@php
    // total: إجمالي السلة
    $total = 0;
@endphp

@if(empty($cart))
    <p class="page-subtitle dark-text">
        {{ FrontLang::t('السلة فارغة حاليا.', 'Your cart is currently empty.') }}
    </p>
    <a class="btn dark-btn" href="{{ route('menu.index') }}">
        {{ FrontLang::t('اذهب للمنيو', 'Go to Menu') }}
    </a>
@else

    {{-- عناصر السلة: صفوف مضغوطة بصورة المنتج وبنفس هوية قالب المنتجات --}}
    <div class="cart-lines">
        @foreach($cart as $index => $item)
            @php
                // itemTotal: إجمالي هذا السطر
                $itemTotal = (float) ($item['final_price'] ?? 0);
                $total += $itemTotal;
                $itemOptions = collect($item['options'] ?? [])
                    ->map(fn ($opt) => trim(FrontLang::db($opt['name'] ?? '', $opt['name_en'] ?? null)
                        .(isset($opt['price']) && (float) $opt['price'] != 0
                            ? ' (+'.number_format((float) $opt['price'], 0).')'
                            : '')))
                    ->filter()
                    ->implode(' • ');
            @endphp

            <div class="cart-line">
                <div class="cart-line__media">
                    @if(!empty($item['image_path']))
                        <img src="{{ asset($item['image_path']) }}" alt="{{ FrontLang::db($item['name'] ?? '', $item['name_en'] ?? null) }}" loading="lazy" onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'><rect width=\'100%25\' height=\'100%25\' fill=\'%23e5dbe5\'/><text x=\'50%25\' y=\'56%25\' font-size=\'52\' text-anchor=\'middle\'>🍽️</text></svg>'">
                    @else
                        <div class="cart-line__placeholder" aria-hidden="true">🍽️</div>
                    @endif
                </div>

                <div class="cart-line__body">
                    <div class="cart-line__head">
                        <h3 class="cart-line__name">
                            {{ FrontLang::db($item['name'] ?? 'منتج', $item['name_en'] ?? null) }}
                        </h3>
                        <form action="{{ route('cart.remove', $index) }}" method="POST" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cart-line__remove" title="{{ FrontLang::t('حذف من السلة', 'Remove from cart') }}" aria-label="{{ FrontLang::t('حذف من السلة', 'Remove from cart') }}">✕</button>
                        </form>
                    </div>

                    @if($itemOptions !== '')
                        <div class="cart-line__options">{{ $itemOptions }}</div>
                    @endif

                    <div class="cart-line__foot">
                        <div class="cart-line__price">
                            {{ number_format($itemTotal, 2) }} {{ $currencyLabel }}
                        </div>

                        <div class="cart-qty">
                            <form action="{{ route('cart.dec', $index) }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="cart-qty--dec" aria-label="Decrease">−</button>
                            </form>
                            <strong>{{ (int)($item['qty'] ?? 1) }}</strong>
                            <form action="{{ route('cart.inc', $index) }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" aria-label="Increase">+</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ملخص السلة --}}
    <div class="card dark-card cart-summary">
        <h3 class="card__title dark-text">
            {{ FrontLang::t('ملخص السلة', 'Cart Summary') }}
        </h3>
        @if($siteSettings?->enable_coupons)
            @if($couponCode)
                <p class="dark-text" style="margin-top:10px;">
                    {{ FrontLang::t('كوبون مطبق:', 'Applied coupon:') }} <strong dir="ltr">{{ $couponCode }}</strong>
                    @if(($couponDiscount ?? 0) > 0)
                        (-{{ number_format($couponDiscount, 2) }} {{ $currencyLabel }})
                    @endif
                </p>
                <form action="{{ route('cart.coupon.remove') }}" method="POST" style="margin-top:6px;">
                    @csrf
                    <button class="btn btn--ghost dark-btn-ghost" type="submit">{{ FrontLang::t('إزالة الكوبون', 'Remove coupon') }}</button>
                </form>
                @error('coupon')<div class="alert alert--danger" style="margin-top:10px;">{{ $message }}</div>@enderror
            @else
                <form action="{{ route('cart.coupon.apply') }}" method="POST" style="display:flex; gap:8px; margin-top:12px; flex-wrap:wrap;">
                    @csrf
                    <input class="input dark-input" name="coupon_code" dir="ltr" placeholder="{{ FrontLang::t('كود الكوبون', 'Coupon code') }}" style="flex:1; min-width:160px; text-transform:uppercase;">
                    <button class="btn dark-btn" type="submit">{{ FrontLang::t('تطبيق', 'Apply') }}</button>
                </form>
                @error('coupon')<div class="alert alert--danger" style="margin-top:10px;">{{ $message }}</div>@enderror
            @endif
        @endif

        <div class="card__price dark-text" style="margin-top:12px;">
            {{ FrontLang::t('الإجمالي:', 'Total:') }}
            {{ number_format($total, 0) }}
            {{ $currencyLabel }}
        </div>
        @if(($couponDiscount ?? 0) > 0)
            <div class="card__price dark-text">
                {{ FrontLang::t('المستحق بعد الخصم:', 'Payable after discount:') }}
                {{ number_format(max($total - $couponDiscount, 0), 2) }}
                {{ $currencyLabel }}
            </div>
        @endif

        <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btn dark-btn" href="{{ route('menu.index') }}">
                {{ FrontLang::t('إضافة منتجات', 'Add Products') }}
            </a>
            <a class="btn dark-btn" href="{{ route('checkout.index') }}">
                {{ FrontLang::t('إتمام الطلب', 'Checkout') }}
            </a>
        </div>
    </div>



@endif
@endsection
