@extends('layouts.engineer')

@section('content')
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">الهوية البصرية</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">الشعار والأيقونة وألوان المطعم — تنعكس في الواجهة والإدارة فور الحفظ.</p>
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
        <form method="POST" action="{{ route('engineer.branding.update') }}" enctype="multipart/form-data" style="display:grid; gap:14px;">
            @csrf

            <div>
                <label class="label">شعار المطعم (Logo)</label>
                <input class="input" type="file" name="logo" accept="image/*" onchange="previewImage(this, 'logoPreview')">
                <small style="opacity:.7;">يظهر في هيدر الموقع. PNG بخلفية شفافة هو الأفضل.</small>
                <div>
                    <img id="logoPreview" src="{{ $siteConfig?->logo_path ? asset($siteConfig->logo_path) : '' }}" alt="" style="{{ $siteConfig?->logo_path ? '' : 'display:none;' }} height:56px; width:auto; margin-top:8px; border-radius:8px;">
                </div>
            </div>

            <div>
                <label class="label">أيقونة الموقع (Favicon)</label>
                <input class="input" type="file" name="favicon" accept="image/*" onchange="previewImage(this, 'faviconPreview')">
                <small style="opacity:.7;">تظهر في تبويب المتصفح والنتائج. PNG مربّعة 512×512 مثالية.</small>
                <div>
                    <img id="faviconPreview" src="{{ $siteConfig?->favicon_path ? asset($siteConfig->favicon_path) : asset('favicon.jpeg') }}" alt="" style="height:36px; width:36px; margin-top:8px; border-radius:6px;">
                </div>
            </div>

            <div>
                <label class="label">اللون الأساسي</label>
                <div class="color-row" style="display:flex; gap:8px; align-items:center;">
                    <input type="color" name="primary_color" value="{{ old('primary_color', $siteConfig?->primary_color ?? '#7A3E78') }}" oninput="syncColor(this)">
                    <input class="input color-hex" type="text" dir="ltr" style="max-width:140px;" value="{{ old('primary_color', $siteConfig?->primary_color ?? '#7A3E78') }}" oninput="syncColorText(this)">
                </div>
            </div>

            <div>
                <label class="label">اللون الفرعي</label>
                <div class="color-row" style="display:flex; gap:8px; align-items:center;">
                    <input type="color" name="secondary_color" value="{{ old('secondary_color', $siteConfig?->secondary_color ?? '#B05800') }}" oninput="syncColor(this)">
                    <input class="input color-hex" type="text" dir="ltr" style="max-width:140px;" value="{{ old('secondary_color', $siteConfig?->secondary_color ?? '#B05800') }}" oninput="syncColorText(this)">
                </div>
            </div>

            <div>
                <label class="label">لون اللمسة (Accent — فوتر وعناوين)</label>
                <div class="color-row" style="display:flex; gap:8px; align-items:center;">
                    <input type="color" name="accent_color" value="{{ old('accent_color', $siteConfig?->accent_color ?? '#C9A227') }}" oninput="syncColor(this)">
                    <input class="input color-hex" type="text" dir="ltr" style="max-width:140px;" value="{{ old('accent_color', $siteConfig?->accent_color ?? '#C9A227') }}" oninput="syncColorText(this)">
                </div>
            </div>

            <div>
                <label class="label">خلفية الوضع الداكن</label>
                <div class="color-row" style="display:flex; gap:8px; align-items:center;">
                    <input type="color" name="dark_background_color" value="{{ old('dark_background_color', $siteConfig?->dark_background_color ?? '#0f0f11') }}" oninput="syncColor(this)">
                    <input class="input color-hex" type="text" dir="ltr" style="max-width:140px;" value="{{ old('dark_background_color', $siteConfig?->dark_background_color ?? '#0f0f11') }}" oninput="syncColorText(this)">
                </div>
            </div>

            <div>
                <label class="label">سطح بطاقات الوضع الداكن</label>
                <div class="color-row" style="display:flex; gap:8px; align-items:center;">
                    <input type="color" name="dark_surface_color" value="{{ old('dark_surface_color', $siteConfig?->dark_surface_color ?? '#1c1c21') }}" oninput="syncColor(this)">
                    <input class="input color-hex" type="text" dir="ltr" style="max-width:140px;" value="{{ old('dark_surface_color', $siteConfig?->dark_surface_color ?? '#1c1c21') }}" oninput="syncColorText(this)">
                </div>
                <small style="opacity:.7;">اتركهما كما هما للحصول على الوضع الداكن الافتراضي.</small>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ الهوية البصرية</button>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">نسخ الهوية</h3>
        <p class="page-subtitle" style="margin:0 0 12px;">صدّر إعدادات الهوية الحالية كملف JSON لاستيرادها في نسخة مطعم آخر، أو أعد التعيين للافتراضي.</p>
        <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
            <a class="btn btn--ghost" href="{{ route('engineer.branding.export') }}">تصدير JSON</a>

            <form method="POST" action="{{ route('engineer.branding.import') }}" enctype="multipart/form-data" style="display:flex; gap:8px; align-items:end; flex-wrap:wrap;">
                @csrf
                <div>
                    <label class="label">استيراد من ملف</label>
                    <input class="input" type="file" name="file" accept=".json,application/json" required>
                </div>
                <button class="btn" type="submit">استيراد</button>
            </form>

            <form method="POST" action="{{ route('engineer.branding.reset') }}" onsubmit="return confirm('سيتم استبدال الألوان والقالب ونصوص الواجهة والمميزات بالقيم الافتراضية وحذف الشعار والأيقونة. متابعة؟');">
                @csrf
                <button class="btn" type="submit" style="background:#b00020;">إعادة التعيين للافتراضي</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function previewImage(input, id) {
    const img = document.getElementById(id);
    if (!img || !input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function (e) { img.src = e.target.result; img.style.display = ''; };
    reader.readAsDataURL(input.files[0]);
}
function syncColor(colorInput) {
    const row = colorInput.closest('.color-row');
    if (row) row.querySelector('.color-hex').value = colorInput.value;
}
function syncColorText(textInput) {
    const row = textInput.closest('.color-row');
    const colorInput = row ? row.querySelector('input[type="color"]') : null;
    if (colorInput && /^#[0-9a-fA-F]{6}$/.test(textInput.value.trim())) {
        colorInput.value = textInput.value.trim();
    }
}
</script>
@endpush
