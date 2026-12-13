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

            <div class="form-actions">
                <button class="btn" type="submit">حفظ المميزات</button>
            </div>
        </form>
    </div>
@endsection
