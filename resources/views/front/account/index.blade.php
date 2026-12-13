@extends('layouts.app')

@php
    use App\Support\FrontLang;
@endphp

@section('content')
<div style="max-width:900px; margin:0 auto; display:grid; gap:14px;">
    <div class="card dark-card">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title dark-text" style="margin:0;">{{ FrontLang::t('حسابي', 'My Account') }}</h2>
                <p class="page-subtitle dark-text" style="margin:6px 0 0;">{{ auth()->user()->name }} — {{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('customer.logout') }}">
                @csrf
                <button class="btn btn--ghost dark-btn-ghost" type="submit">{{ FrontLang::t('تسجيل الخروج', 'Logout') }}</button>
            </form>
        </div>
    </div>

    <div class="card dark-card">
        <h3 class="card__title dark-text" style="margin:0 0 10px;">{{ FrontLang::t('عناويني', 'My Addresses') }}</h3>

        @if($addresses->isEmpty())
            <p class="page-subtitle dark-text">{{ FrontLang::t('لا توجد عناوين محفوظة بعد.', 'No saved addresses yet.') }}</p>
        @else
            <div style="display:grid; gap:10px;">
                @foreach($addresses as $address)
                    <div style="border:1px solid rgba(127,127,127,.25); border-radius:12px; padding:10px 12px;">
                        <strong class="dark-text">{{ $address->label ?: FrontLang::t('عنوان', 'Address') }}</strong>
                        @if($address->is_default)
                            <span class="badge" style="background:var(--primary-color); color:#fff;">{{ FrontLang::t('افتراضي', 'Default') }}</span>
                        @endif
                        <div class="dark-text" style="margin-top:4px;">{{ $address->address }}</div>
                        @if($address->map_address && $address->map_address !== $address->address)
                            <div class="dark-text" style="opacity:.75; font-size:13px;">{{ $address->map_address }}</div>
                        @endif
                        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:8px;">
                            @if(!$address->is_default)
                                <form method="POST" action="{{ route('customer.addresses.default', $address) }}">@csrf<button class="btn btn--small dark-btn-ghost" type="submit">{{ FrontLang::t('جعله افتراضيًّا', 'Make default') }}</button></form>
                            @endif
                            <form method="POST" action="{{ route('customer.addresses.destroy', $address) }}" onsubmit="return confirm('{{ FrontLang::t('حذف العنوان؟', 'Delete this address?') }}')">@csrf @method('DELETE')<button class="btn btn--small dark-btn-ghost" type="submit">{{ FrontLang::t('حذف', 'Delete') }}</button></form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('customer.addresses.store') }}" style="display:grid; gap:10px; margin-top:14px;">
            @csrf
            <div>
                <label class="label dark-text">{{ FrontLang::t('اسم العنوان (اختياري)', 'Address label (optional)') }}</label>
                <input class="input dark-input" type="text" name="label" placeholder="{{ FrontLang::t('مثال: المنزل', 'Example: Home') }}">
            </div>
            <div>
                <label class="label dark-text">{{ FrontLang::t('العنوان', 'Address') }} *</label>
                <input class="input dark-input" type="text" name="address" required>
            </div>
            <div>
                <label class="label dark-text">{{ FrontLang::t('وصف الموقع (من الخريطة)', 'Location description') }}</label>
                <input class="input dark-input" type="text" name="map_address">
            </div>
            <div class="checkout-two" style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px;">
                <input class="input dark-input" type="number" step="any" name="lat" placeholder="lat">
                <input class="input dark-input" type="number" step="any" name="lng" placeholder="lng">
            </div>
            <label class="dark-text" style="display:flex; gap:8px; align-items:center;">
                <input type="checkbox" name="is_default" value="1"> {{ FrontLang::t('اجعله العنوان الافتراضي', 'Make it the default address') }}
            </label>
            <div><button class="btn dark-btn" type="submit">{{ FrontLang::t('إضافة العنوان', 'Add address') }}</button></div>
        </form>
    </div>

    <div class="card dark-card">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap;">
            <h3 class="card__title dark-text" style="margin:0;">{{ FrontLang::t('آخر الطلبات', 'Latest Orders') }}</h3>
            <a class="btn btn--small dark-btn-ghost" href="{{ route('customer.orders') }}">{{ FrontLang::t('جميع الطلبات', 'All orders') }}</a>
        </div>

        @if($latestOrders->isEmpty())
            <p class="page-subtitle dark-text" style="margin-top:10px;">{{ FrontLang::t('لا توجد طلبات بعد.', 'No orders yet.') }}</p>
        @else
            <div style="display:grid; gap:10px; margin-top:12px;">
                @foreach($latestOrders as $order)
                    <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; border:1px solid rgba(127,127,127,.25); border-radius:12px; padding:10px 12px;">
                        <div>
                            <strong class="dark-text" dir="ltr">{{ $order->code }}</strong>
                            <span class="dark-text" style="opacity:.75;"> — {{ optional($order->created_at)->format('Y-m-d') }} — {{ $order->status }}</span>
                            <div class="dark-text">{{ number_format((float) $order->total, 2) }} {{ $currencyLabel }}</div>
                        </div>
                        <a class="btn btn--small dark-btn" href="{{ route('customer.orders.show', $order) }}">{{ FrontLang::t('التفاصيل', 'Details') }}</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="card dark-card">
        <h3 class="card__title dark-text" style="margin:0 0 12px;">{{ FrontLang::t('المفضلة', 'Favorites') }}</h3>
        @if($favorites->isEmpty())
            <p class="page-subtitle dark-text">{{ FrontLang::t('لا توجد منتجات مفضلة بعد.', 'No favorites yet.') }}</p>
        @else
            <div class="menu-products">
                @foreach($favorites as $p)
                    @include('front.partials.product-row', ['p' => $p])
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
