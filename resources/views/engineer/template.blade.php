@extends('layouts.engineer')

@section('content')
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">قالب عرض المنتجات</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">اختر شكل بطاقة المنتج في المنيو والصفحة الرئيسية — الألوان مستقلة وتُضبط من الهوية البصرية.</p>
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
        <form method="POST" action="{{ route('engineer.template.update') }}">
            @csrf

            <div class="template-options">
                <label class="template-option">
                    <input type="radio" name="product_template" value="glass" {{ (($siteConfig?->product_template ?? 'glass') === 'glass') ? 'checked' : '' }}>
                    <strong>زجاجي</strong>
                    <div class="template-preview" style="background:linear-gradient(135deg, rgba(155,92,152,.35), rgba(255,255,255,.25));">
                        <div style="position:absolute; inset-inline-end:10px; top:14px; width:38%; height:52px; border-radius:10px; background:var(--primary-color); opacity:.75;"></div>
                        <div style="position:absolute; inset-inline-start:10px; top:18px; width:44%; height:8px; border-radius:99px; background:rgba(127,127,127,.5);"></div>
                        <div style="position:absolute; inset-inline-start:10px; top:32px; width:52%; height:7px; border-radius:99px; background:rgba(127,127,127,.35);"></div>
                        <div style="position:absolute; inset-inline-start:10px; bottom:10px; width:34%; height:16px; border-radius:99px; border:1.5px solid var(--primary-color);"></div>
                    </div>
                    <small style="opacity:.75;">شفاف عائم مموه — الشكل الحالي لمطعم مأرب.</small>
                </label>

                <label class="template-option">
                    <input type="radio" name="product_template" value="classic" {{ (($siteConfig?->product_template ?? 'glass') === 'classic') ? 'checked' : '' }}>
                    <strong>كلاسيكي</strong>
                    <div class="template-preview" style="background:#fff;">
                        <div style="position:absolute; top:0; right:0; left:0; height:34px; background:var(--primary-color); opacity:.75;"></div>
                        <div style="position:absolute; inset-inline-start:10px; top:44px; width:48%; height:8px; border-radius:99px; background:rgba(127,127,127,.5);"></div>
                        <div style="position:absolute; inset-inline-start:10px; bottom:10px; width:34%; height:16px; border-radius:99px; border:1.5px solid var(--primary-color);"></div>
                    </div>
                    <small style="opacity:.75;">بطاقة بيضاء بصورة علوية عريضة — الشكل التقليدي المألوف.</small>
                </label>

                <label class="template-option">
                    <input type="radio" name="product_template" value="compact" {{ (($siteConfig?->product_template ?? 'glass') === 'compact') ? 'checked' : '' }}>
                    <strong>مدمج (قائمة)</strong>
                    <div class="template-preview" style="background:linear-gradient(135deg, rgba(155,92,152,.3), rgba(255,255,255,.2));">
                        <div style="position:absolute; inset-inline-end:10px; top:50%; transform:translateY(-50%); width:34px; height:34px; border-radius:8px; background:var(--primary-color); opacity:.75;"></div>
                        <div style="position:absolute; inset-inline-start:10px; top:24px; width:52%; height:8px; border-radius:99px; background:rgba(127,127,127,.5);"></div>
                        <div style="position:absolute; inset-inline-start:10px; bottom:14px; width:30%; height:14px; border-radius:99px; border:1.5px solid var(--primary-color);"></div>
                    </div>
                    <small style="opacity:.75;">صفوف صغيرة بكثافة عالية — مناسب للقوائم الطويلة.</small>
                </label>

                <label class="template-option">
                    <input type="radio" name="product_template" value="grid" {{ (($siteConfig?->product_template ?? 'glass') === 'grid') ? 'checked' : '' }}>
                    <strong>شبكي (صورة كبيرة)</strong>
                    <div class="template-preview" style="background:linear-gradient(160deg, rgba(155,92,152,.4), rgba(255,255,255,.2));">
                        <div style="position:absolute; top:0; right:0; left:0; height:42px; background:var(--primary-color); opacity:.8;"></div>
                        <div style="position:absolute; inset-inline-start:10px; top:50px; width:52%; height:8px; border-radius:99px; background:rgba(127,127,127,.5);"></div>
                        <div style="position:absolute; inset-inline-start:10px; bottom:10px; width:36%; height:16px; border-radius:99px; border:1.5px solid var(--primary-color);"></div>
                    </div>
                    <small style="opacity:.75;">صورة علوية كبيرة بارزة — يلفت العين للطبق أولًا.</small>
                </label>
            </div>

            <hr style="margin:18px 0; border:0; border-top:1px solid rgba(127,127,127,.25);">

            <h3 class="card__title" style="margin:0 0 12px;">التصميم والتخطيط</h3>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">خط الموقع</label>
                    <select class="input" name="font_family">
                        @foreach(['system' => 'النظام الافتراضي', 'cairo' => 'Cairo', 'tajawal' => 'Tajawal', 'plex' => 'IBM Plex Sans Arabic', 'rubik' => 'Rubik'] as $fontValue => $fontLabel)
                            <option value="{{ $fontValue }}" {{ old('font_family', $siteConfig?->font_family ?? 'system') === $fontValue ? 'selected' : '' }}>{{ $fontLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">انحناء الحواف (البطاقات)</label>
                    <select class="input" name="border_radius_preset">
                        @foreach(['soft' => 'ناعم (18px)', 'classic' => 'كلاسيكي (12px)', 'sharp' => 'حاد (6px)', 'round' => 'دائري (28px)'] as $radiusValue => $radiusLabel)
                            <option value="{{ $radiusValue }}" {{ old('border_radius_preset', $siteConfig?->border_radius_preset ?? 'soft') === $radiusValue ? 'selected' : '' }}>{{ $radiusLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">عمق الظلال</label>
                    <select class="input" name="shadow_preset">
                        @foreach(['soft' => 'ناعم', 'strong' => 'قوي', 'flat' => 'بدون ظل'] as $shadowValue => $shadowLabel)
                            <option value="{{ $shadowValue }}" {{ old('shadow_preset', $siteConfig?->shadow_preset ?? 'soft') === $shadowValue ? 'selected' : '' }}>{{ $shadowLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">نمط الهيدر</label>
                    <select class="input" name="header_style">
                        @foreach(['classic' => 'كلاسيكي (مصمت)', 'glass' => 'زجاجي', 'transparent' => 'شفاف متدرّج', 'minimal' => 'بسيط فاتح'] as $headerValue => $headerLabel)
                            <option value="{{ $headerValue }}" {{ old('header_style', $siteConfig?->header_style ?? 'classic') === $headerValue ? 'selected' : '' }}>{{ $headerLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">نمط الفوتر</label>
                    <select class="input" name="footer_style">
                        @foreach(['columns' => 'أعمدة كاملة', 'compact' => 'مضغوط', 'minimal' => 'بسيط متمركز'] as $footerValue => $footerLabel)
                            <option value="{{ $footerValue }}" {{ old('footer_style', $siteConfig?->footer_style ?? 'columns') === $footerValue ? 'selected' : '' }}>{{ $footerLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions" style="margin-top:14px;">
                <button class="btn" type="submit">حفظ القالب والتصميم</button>
            </div>
        </form>
    </div>
@endsection
