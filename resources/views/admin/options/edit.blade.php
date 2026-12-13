<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل خيار - مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    @php $brandFont = \App\Support\SiteSettings::current()?->font_family; @endphp
    @if($brandFont && $brandFont !== 'system')<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family={{ match($brandFont) { 'cairo' => 'Cairo:wght@400;700;900', 'tajawal' => 'Tajawal:wght@400;700;900', 'plex' => 'IBM+Plex+Sans+Arabic:wght@400;600;700', 'rubik' => 'Rubik:wght@400;600;800', default => '' } }}&display=swap" rel="stylesheet">@endif
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
</head>
<body>

<div class="container" style="max-width:700px; margin-top:20px;">
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title">تعديل خيار</h2>
                <p class="page-subtitle">تابع لمجموعة: <strong>{{ $option->optionGroup->name }}

        </strong></p>
            </div>
            <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
        </div>

        @if($errors->any())
            <div class="alert alert--danger">{{ $errors->first() }}</div>
        @endif
    </div>

    <div class="card" style="margin-top:14px;">
        <form action="{{ route('admin.options.update', $option) }}" method="POST" style="display:grid; gap:12px;">
            @csrf
            @method('PUT')

            <!-- اسم الخيار -->
            <div>
                <label class="label">اسم الخيار</label>
                <input class="input" type="text" name="name" id="name"
                    value="{{ old('name', $option->name) }}" required>
            </div>

            <div>
                <label class="label">اسم الخيار (EN)</label>
                <div class="field-row">
                    <input class="input" type="text" name="name_en" id="name_en"
                        value="{{ old('name_en', $option->name_en) }}">
                    <button type="button" class="btn translate-btn" data-from="name" data-to="name_en">
                        ترجمة تلقائية
                    </button>
                </div>
            </div>

            <!-- فرق السعر -->
            <div>
                <label class="label">فرق السعر (ريال)</label>
                <input class="input" type="number" name="price_delta" value="{{ old('price_delta', $option->price_delta) }}" step="0.01" required>
            </div>

            <!-- ترتيب -->
            <div>
                <label class="label">ترتيب الظهور</label>
                <input class="input" type="number" name="sort_order" value="{{ old('sort_order', $option->sort_order) }}" min="0">
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ التعديل</button>
                <a class="btn btn--ghost" href="{{ route('admin.options.index', $option->optionGroup) }}">رجوع</a>
            </div>
        </form>
    </div>
</div>
<script src="{{ asset('js/auto-translate.js') }}"></script>
<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
