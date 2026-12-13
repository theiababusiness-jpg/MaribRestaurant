@extends('layouts.engineer')

@section('content')
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">لوحة المهندس</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">الهوية والقوالب والمميزات — تُعدَّل من هنا وتنعكس في كل الموقع فورًا.</p>
            </div>
            <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة المطعم</a>
        </div>

        @if(session('success'))
            <div class="alert alert--success" style="margin-top:12px;">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert--danger" style="margin-top:12px;">{{ $errors->first() }}</div>
        @endif
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 12px;">الهوية الحالية</h3>

        <div style="display:grid; gap:12px;">
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <strong>الشعار:</strong>
                @if($siteConfig?->logo_path)
                    <img src="{{ asset($siteConfig->logo_path) }}" alt="" style="height:44px; width:auto; border-radius:8px;">
                @else
                    <span style="opacity:.7;">غير مضبوط — يظهر اسم الموقع نصًّا في الهيدر</span>
                @endif
                <span style="margin-inline-start:12px;"><strong>الأيقونة:</strong>
                    @if($siteConfig?->favicon_path)
                        <img src="{{ asset($siteConfig->favicon_path) }}" alt="" style="height:28px; width:28px; vertical-align:middle;">
                    @else
                        الافتراضية
                    @endif
                </span>
            </div>

            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <strong>الألوان:</strong>
                <span class="swatch" style="background:{{ $siteConfig?->primary_color ?: '#7A3E78' }}" title="الأساسي"></span>
                <span dir="ltr">{{ $siteConfig?->primary_color ?: '#7A3E78' }}</span>
                <span class="swatch" style="background:{{ $siteConfig?->secondary_color ?: '#B05800' }}" title="الفرعي"></span>
                <span dir="ltr">{{ $siteConfig?->secondary_color ?: '#B05800' }}</span>
                <span class="swatch" style="background:{{ $siteConfig?->accent_color ?: '#C9A227' }}" title="اللمسة"></span>
                <span dir="ltr">{{ $siteConfig?->accent_color ?: '#C9A227' }}</span>
            </div>

            <div>
                <strong>قالب المنتجات:</strong>
                {{ ['glass' => 'زجاجي', 'classic' => 'كلاسيكي', 'compact' => 'مدمج قائمة', 'grid' => 'شبكي'][ $siteConfig?->product_template ?? 'glass'] ?? ($siteConfig?->product_template ?? 'glass') }}
            </div>

            <div style="display:flex; gap:18px; flex-wrap:wrap; align-items:center;">
                <span><strong>الطلب أونلاين:</strong>
                    @if($siteConfig?->enable_online_ordering ?? true)<span class="badge badge--ok">مفعّل</span>@else<span class="badge badge--off">موقوف</span>@endif
                </span>
                <span><strong>زر الواتساب:</strong>
                    @if($siteConfig?->show_whatsapp_button ?? true)<span class="badge badge--ok">مفعّل</span>@else<span class="badge badge--off">مخفي</span>@endif
                </span>
                <span><strong>الوضع الداكن:</strong>
                    @if($siteConfig?->enable_dark_mode ?? true)<span class="badge badge--ok">مفعّل</span>@else<span class="badge badge--off">موقوف</span>@endif
                </span>
                <span><strong>تشغيل السلايدر:</strong>
                    @if($siteConfig?->slider_autoplay_enabled ?? true)<span class="badge badge--ok">مفعّل</span>@else<span class="badge badge--off">موقوف</span>@endif
                </span>
                <span><strong>حالة لوحة المهندس:</strong>
                    @if($panelEnabled)<span class="badge badge--ok">مفعّلة</span>@else<span class="badge badge--off">مخفية</span>@endif
                </span>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 12px;">أقسام التحكم</h3>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btn" href="{{ route('engineer.branding.edit') }}">الهوية البصرية والألوان</a>
            <a class="btn btn--ghost" href="{{ route('engineer.template.edit') }}">قالب المنتجات</a>
            <a class="btn btn--ghost" href="{{ route('engineer.home.edit') }}">الصفحة الرئيسية</a>
            <a class="btn btn--ghost" href="{{ route('engineer.features.edit') }}">المميزات</a>
            <a class="btn btn--ghost" href="{{ route('engineer.backup.index') }}">النسخ الاحتياطي</a>
        </div>
    </div>
@endsection
