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

    <div style="display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px;">
        <div class="card dark-card" style="text-align:center;">
            <div class="dark-text" style="font-size:24px; font-weight:800;">{{ auth()->user()->orders()->count() }}</div>
            <div class="dark-text" style="opacity:.75; font-size:13px;">{{ FrontLang::t('طلباتي', 'My Orders') }}</div>
        </div>
        <div class="card dark-card" style="text-align:center;">
            <div class="dark-text" style="font-size:24px; font-weight:800;">{{ $addresses->count() }}</div>
            <div class="dark-text" style="opacity:.75; font-size:13px;">{{ FrontLang::t('عناويني', 'My Addresses') }}</div>
        </div>
        <div class="card dark-card" style="text-align:center;">
            <div class="dark-text" style="font-size:24px; font-weight:800;">{{ $favorites->count() }}</div>
            <div class="dark-text" style="opacity:.75; font-size:13px;">{{ FrontLang::t('المفضلة', 'Favorites') }}</div>
        </div>
    </div>

    <div class="card dark-card">
        <h3 class="card__title dark-text" style="margin:0 0 12px;">{{ FrontLang::t('بياناتي', 'My Details') }}</h3>
        <form method="POST" action="{{ route('customer.account.update') }}" style="display:grid; gap:10px;">
            @csrf
            <div>
                <label class="label dark-text">{{ FrontLang::t('الاسم الكامل', 'Full name') }} *</label>
                <input class="input dark-input" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required minlength="2" autocomplete="name">
            </div>
            <div>
                <label class="label dark-text">{{ FrontLang::t('البريد الإلكتروني', 'Email') }} *</label>
                <input class="input dark-input" type="email" name="email" dir="ltr" value="{{ old('email', auth()->user()->email) }}" required autocomplete="email">
            </div>
            <div>
                <label class="label dark-text">{{ FrontLang::t('رقم الجوال', 'Phone') }}{{ ($siteSettings?->customer_phone_required ?? false) ? ' *' : '' }}</label>
                <input class="input dark-input" type="tel" name="phone" dir="ltr" value="{{ old('phone', auth()->user()->phone) }}" autocomplete="tel" {{ ($siteSettings?->customer_phone_required ?? false) ? 'required' : '' }}>
            </div>
            <div><button class="btn dark-btn" type="submit">{{ FrontLang::t('حفظ البيانات', 'Save details') }}</button></div>
        </form>

        <hr style="margin:18px 0; border:0; border-top:1px solid rgba(127,127,127,.25);">

        <h3 class="card__title dark-text" style="margin:0 0 12px;">{{ FrontLang::t('تغيير كلمة المرور', 'Change Password') }}</h3>
        <form method="POST" action="{{ route('customer.password.update') }}" style="display:grid; gap:10px;">
            @csrf
            <div>
                <label class="label dark-text">{{ FrontLang::t('كلمة المرور الحالية', 'Current password') }} *</label>
                <input class="input dark-input" type="password" name="current_password" required autocomplete="current-password">
            </div>
            <div>
                <label class="label dark-text">{{ FrontLang::t('كلمة المرور الجديدة', 'New password') }} *</label>
                <input class="input dark-input" type="password" name="password" required minlength="8" autocomplete="new-password">
                <small class="dark-text" style="opacity:.7; display:block; margin-top:4px;">{{ FrontLang::t('8 أحرف على الأقل وتحتوي أحرفًا وأرقامًا.', 'At least 8 characters with letters and numbers.') }}</small>
            </div>
            <div>
                <label class="label dark-text">{{ FrontLang::t('تأكيد كلمة المرور الجديدة', 'Confirm new password') }} *</label>
                <input class="input dark-input" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>
            <div><button class="btn dark-btn" type="submit">{{ FrontLang::t('تغيير كلمة المرور', 'Change password') }}</button></div>
        </form>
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
                        <details style="margin-top:8px;">
                            <summary class="dark-text" style="cursor:pointer; font-weight:700;">{{ FrontLang::t('تعديل العنوان', 'Edit address') }}</summary>
                            <form method="POST" action="{{ route('customer.addresses.update', $address) }}" style="display:grid; gap:8px; margin-top:10px;">
                                @csrf
                                @method('PUT')
                                <input class="input dark-input" type="text" name="label" value="{{ $address->label }}" placeholder="{{ FrontLang::t('اسم العنوان', 'Label') }}">
                                <input class="input dark-input" type="text" name="address" value="{{ $address->address }}" required minlength="5">
                                <input class="input dark-input" type="text" name="map_address" value="{{ $address->map_address }}" placeholder="{{ FrontLang::t('وصف الموقع', 'Location description') }}">
                                <div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px;">
                                    <input class="input dark-input" type="number" step="any" min="-90" max="90" name="lat" value="{{ $address->lat }}" placeholder="lat">
                                    <input class="input dark-input" type="number" step="any" min="-180" max="180" name="lng" value="{{ $address->lng }}" placeholder="lng">
                                </div>
                                <label class="dark-text" style="display:flex; gap:8px; align-items:center;">
                                    <input type="checkbox" name="is_default" value="1" {{ $address->is_default ? 'checked' : '' }}> {{ FrontLang::t('افتراضي', 'Default') }}
                                </label>
                                <div><button class="btn btn--small dark-btn" type="submit">{{ FrontLang::t('حفظ العنوان', 'Save address') }}</button></div>
                            </form>
                        </details>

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
            <div>
                <button type="button" id="accountMyLocationBtn" class="btn btn--ghost dark-btn-ghost">{{ FrontLang::t('استخدام موقعي الحالي', 'Use my current location') }}</button>
                <small class="dark-text" style="opacity:.7; display:block; margin-top:4px;">{{ FrontLang::t('بنقرة واحدة نملأ الإحداثيات ووصف الموقع تلقائيًّا.', 'One click fills coordinates and location description automatically.') }}</small>
            </div>
            <div class="checkout-two" style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px;">
                <input class="input dark-input" type="number" step="any" min="-90" max="90" name="lat" placeholder="lat">
                <input class="input dark-input" type="number" step="any" min="-180" max="180" name="lng" placeholder="lng">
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
    <div class="card dark-card" style="border-color:rgba(176,0,32,.4);">
        <h3 class="card__title dark-text" style="margin:0 0 8px;">{{ FrontLang::t('حذف الحساب', 'Delete Account') }}</h3>
        <p class="page-subtitle dark-text" style="margin:0 0 12px;">{{ FrontLang::t('حذف حسابك وعناوينك ومفضلتك نهائيًّا. ستبقى طلباتك السابقة في النظام دون ربط بحسابك.', 'Permanently delete your account, addresses and favorites. Your previous orders will remain without an account link.') }}</p>
        <form method="POST" action="{{ route('customer.account.delete') }}" onsubmit="return confirm('{{ FrontLang::t('تأكيد حذف الحساب نهائيًّا؟', 'Permanently delete your account?') }}')" style="display:grid; gap:10px; max-width:420px;">
            @csrf
            <div>
                <label class="label dark-text">{{ FrontLang::t('كلمة المرور للتأكيد', 'Password to confirm') }} *</label>
                <input class="input dark-input" type="password" name="password" required autocomplete="current-password">
            </div>
            <div><button class="btn" type="submit" style="background:#b00020; color:#fff;">{{ FrontLang::t('حذف حسابي نهائيًّا', 'Delete my account permanently') }}</button></div>
        </form>
    </div>
</div>

<script>
document.getElementById('accountMyLocationBtn')?.addEventListener('click', function (event) {
    const form = event.currentTarget.closest('form');
    if (!navigator.geolocation) {
        alert('المتصفح لا يدعم تحديد الموقع.');
        return;
    }

    navigator.geolocation.getCurrentPosition(function (pos) {
        const lat = pos.coords.latitude;
        const lng = pos.coords.longitude;
        const latInput = form.querySelector('input[name="lat"]');
        const lngInput = form.querySelector('input[name="lng"]');
        if (latInput) latInput.value = lat.toFixed(6);
        if (lngInput) lngInput.value = lng.toFixed(6);

        fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + lat + '&lon=' + lng + '&accept-language=ar', { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d && d.display_name) {
                    const mapInput = form.querySelector('input[name="map_address"]');
                    if (mapInput) mapInput.value = d.display_name;
                    const addressInput = form.querySelector('input[name="address"]');
                    if (addressInput && !addressInput.value) addressInput.value = d.display_name;
                }
            })
            .catch(function () {});
    }, function () {
        alert('تعذر الحصول على موقعك الحالي. تأكد من إذن المتصفح للموقع.');
    }, { enableHighAccuracy: true, timeout: 15000 });
});
</script>
@endsection
