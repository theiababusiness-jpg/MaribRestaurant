@extends('layouts.engineer')

@section('content')
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">المميزات والتشغيل</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">تشغيل أو إيقاف خدمات الموقع لكل مطعم على حدة.</p>
            </div>
            <a class="btn btn--ghost" href="{{ route('engineer.dashboard') }}">نظرة عامة</a>
        </div>

        @if(session('success'))
            <div class="alert alert--success" style="margin-top:12px;">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert--danger" style="margin-top:12px;">{{ $errors->first() }}</div>
        @endif
    </div>

    <div class="card" style="margin-top:14px;">
        <form method="POST" action="{{ route('engineer.features.update') }}" style="display:grid; gap:16px;">
            @csrf

            <div>
                <label class="label">نمط الطلب</label>
                <select class="input" name="ordering_mode" style="max-width:420px;">
                    <option value="full" {{ old('ordering_mode', $siteConfig?->ordering_mode ?? 'full') === 'full' ? 'selected' : '' }}>نظام الطلب الكامل (سلة + دفع + حسابات اختيارية)</option>
                    <option value="whatsapp_only" {{ old('ordering_mode', $siteConfig?->ordering_mode ?? 'full') === 'whatsapp_only' ? 'selected' : '' }}>واتساب فقط (اختيار وجبات وإرسال الطلب واتساب مباشرة دون تعبئة بيانات)</option>
                </select>
                <small style="opacity:.7;">في وضع «واتساب فقط» تظهر سلة زجاجية عائمة عند اختيار أول منتج، وتتعطل صفحات السلة والدفع وحسابات العملاء تلقائيًّا (بياناتها محفوظة). طلب الواتساب يُسجَّل أيضًا كطلب في لوحة المطعم وتُفرَّغ السلة بعد إرساله.</small>
            </div>

            <div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px;">
                <div>
                    <label class="label">رقم الواتساب العام (التواصل)</label>
                    <input class="input" name="whatsapp_number" dir="ltr" inputmode="tel" placeholder="9665xxxxxxxx" value="{{ old('whatsapp_number', $siteConfig?->whatsapp_number) }}">
                    <small style="opacity:.7;">يظهر في التذييل وزر الواتساب العائم وصفحات التواصل والمنتج.</small>
                </div>
                <div>
                    <label class="label">رقم واتساب استلام الطلبات</label>
                    <input class="input" name="whatsapp_order_number" dir="ltr" inputmode="tel" placeholder="9665xxxxxxxx" value="{{ old('whatsapp_order_number', $siteConfig?->whatsapp_order_number) }}">
                    <small style="opacity:.7;">يُرسَل إليه طلب العميل في وضع «واتساب فقط». اتركه فارغًا لاستخدام الرقم العام أعلاه. يُحفظ بصيغة دولية (بدون + أو صفر البداية).</small>
                </div>
            </div>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="enable_online_ordering" value="1" {{ old('enable_online_ordering', $siteConfig?->enable_online_ordering ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>الطلب أونلاين</strong> — إيقافه يخفي أزرار الإضافة للسلة ويُظهر أزرار التواصل والاتصال بدلًا منها في البطاقات وصفحة المنتج.</span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="show_whatsapp_button" value="1" {{ old('show_whatsapp_button', $siteConfig?->show_whatsapp_button ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>زر الواتساب العائم</strong> — الزر الأخضر أسفل الشاشة في كل الصفحات.</span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="enable_dark_mode" value="1" {{ old('enable_dark_mode', $siteConfig?->enable_dark_mode ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>الوضع الداكن</strong> — زر التبديل في هيدر الموقع (إيقافه يُبقي الواجهة فاتحة دائمًا).</span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="slider_autoplay_enabled" value="1" {{ old('slider_autoplay_enabled', $siteConfig?->slider_autoplay_enabled ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>التشغيل التلقائي لسلايدر العروض</strong> — يستمر التنقل اليدوي (سحب/نقاط) عند الإيقاف.</span>
            </label>

            <hr style="margin:4px 0; border:0; border-top:1px solid rgba(127,127,127,.25);">

            <h3 class="card__title" style="margin:0;">الدفع والكوبونات والحسابات</h3>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="enable_coupons" value="1" {{ old('enable_coupons', $siteConfig?->enable_coupons ?? false) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>الكوبونات</strong> — تُدار من لوحة المطعم (الكوبونات). إيقافها يُخفي حقل الكوبون من السلة والدفع كليًّا.</span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="enable_customer_accounts" value="1" {{ old('enable_customer_accounts', $siteConfig?->enable_customer_accounts ?? false) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>حسابات العملاء</strong> — التسجيل والعناوين والطلبات والمفضلة. إيقافها يُخفي روابط الحساب ويُبقي الشراء كضيف.</span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="customer_registration_enabled" value="1" {{ old('customer_registration_enabled', $siteConfig?->customer_registration_enabled ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>فتح التسجيل</strong> — إيقافه يمنع إنشاء حسابات جديدة ويبقي دخول العملاء الحاليين (عند تفعيل الحسابات).</span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="customer_phone_required" value="1" {{ old('customer_phone_required', $siteConfig?->customer_phone_required ?? false) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>رقم الجوال مطلوب عند التسجيل</strong> — عند الإيقاف يكون الرقم اختياريًّا في نموذج التسجيل (يبقى مطلوبًا دائمًا في إتمام الطلب للتواصل).</span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="require_account_for_checkout" value="1" {{ old('require_account_for_checkout', $siteConfig?->require_account_for_checkout ?? false) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>طلب حساب قبل إتمام الطلب</strong> — عند التفعيل يُحوَّل الزائر غير المسجّل لتسجيل الدخول قبل الدفع.</span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="payment_cash_enabled" value="1" {{ old('payment_cash_enabled', $siteConfig?->payment_cash_enabled ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>الدفع كاش عند الاستلام</strong></span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="payment_moyasar_enabled" value="1" {{ old('payment_moyasar_enabled', $siteConfig?->payment_moyasar_enabled ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>بوابة Moyasar</strong> — تظهر فقط إن كانت مفاتيحها مضبوطة في `.env` وعند التفعيل هنا.</span>
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="toggle-switch"><input type="checkbox" name="payment_myfatoorah_enabled" value="1" {{ old('payment_myfatoorah_enabled', $siteConfig?->payment_myfatoorah_enabled ?? false) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                <span><strong>بوابة MyFatoorah</strong> — تظهر فقط إن كانت مفاتيحها مضبوطة في `.env` وعند التفعيل هنا.</span>
            </label>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">اسم خيار الكاش بالعربي</label>
                    <input class="input" name="payment_cash_label" value="{{ old('payment_cash_label', $siteConfig?->payment_cash_label) }}">
                </div>
                <div>
                    <label class="label">اسم خيار الكاش بالإنجليزي</label>
                    <input class="input" name="payment_cash_label_en" value="{{ old('payment_cash_label_en', $siteConfig?->payment_cash_label_en) }}">
                </div>
                <div>
                    <label class="label">اسم خيار Moyasar بالعربي</label>
                    <input class="input" name="payment_moyasar_label" value="{{ old('payment_moyasar_label', $siteConfig?->payment_moyasar_label) }}">
                </div>
                <div>
                    <label class="label">اسم خيار Moyasar بالإنجليزي</label>
                    <input class="input" name="payment_moyasar_label_en" value="{{ old('payment_moyasar_label_en', $siteConfig?->payment_moyasar_label_en) }}">
                </div>
                <div>
                    <label class="label">اسم خيار MyFatoorah بالعربي</label>
                    <input class="input" name="payment_myfatoorah_label" value="{{ old('payment_myfatoorah_label', $siteConfig?->payment_myfatoorah_label) }}">
                </div>
                <div>
                    <label class="label">اسم خيار MyFatoorah بالإنجليزي</label>
                    <input class="input" name="payment_myfatoorah_label_en" value="{{ old('payment_myfatoorah_label_en', $siteConfig?->payment_myfatoorah_label_en) }}">
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ المميزات</button>
            </div>
        </form>
    </div>
@endsection
