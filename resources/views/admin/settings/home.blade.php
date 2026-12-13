<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بيانات الصفحة الرئيسية - مطعم مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    @php $brandFont = \App\Support\SiteSettings::current()?->font_family; @endphp
    @if($brandFont && $brandFont !== 'system')<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family={{ match($brandFont) { 'cairo' => 'Cairo:wght@400;700;900', 'tajawal' => 'Tajawal:wght@400;700;900', 'plex' => 'IBM+Plex+Sans+Arabic:wght@400;600;700', 'rubik' => 'Rubik:wght@400;600;800', default => '' } }}&display=swap" rel="stylesheet">@endif
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
</head>
<body>

<div class="container" style="max-width:780px; margin-top:20px;">
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">بيانات الصفحة الرئيسية والفوتر</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">عنوان ووصف الصفحة الرئيسية في محركات البحث والمشاركة، ونصوص تذييل الموقع بالأسفل.</p>
            </div>
            <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
        </div>

        @if(session('success'))
            <div class="alert alert--success" style="margin-top:12px;">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert--danger" style="margin-top:12px;">{{ $errors->first() }}</div>
        @endif
    </div>

    <div class="card" style="margin-top:14px;">
        <form method="POST" action="{{ route('admin.settings.site') }}" style="display:grid; gap:14px;">
            @csrf

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">عنوان الصفحة الرئيسية بالعربي</label>
                    <input class="input" name="home_meta_title" value="{{ old('home_meta_title', $siteConfig?->home_meta_title) }}">
                </div>
                <div>
                    <label class="label">عنوان الصفحة الرئيسية بالإنجليزي</label>
                    <input class="input" name="home_meta_title_en" value="{{ old('home_meta_title_en', $siteConfig?->home_meta_title_en) }}">
                </div>
            </div>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">وصف الصفحة الرئيسية بالعربي</label>
                    <textarea class="input" name="home_meta_description" rows="3">{{ old('home_meta_description', $siteConfig?->home_meta_description) }}</textarea>
                </div>
                <div>
                    <label class="label">وصف الصفحة الرئيسية بالإنجليزي</label>
                    <textarea class="input" name="home_meta_description_en" rows="3">{{ old('home_meta_description_en', $siteConfig?->home_meta_description_en) }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ بيانات الصفحة الرئيسية</button>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">نصوص التذييل (Footer)</h3>
        <p class="page-subtitle" style="margin:0 0 12px;">كل نصوص أسفل الموقع. الحقول المرتبطة (أرقام التواصل، العنوان، ساعات العمل، رابط الخريطة، اسم الموقع، الفروع) تُدار من إعدادات الموقع وصفحة الفروع.</p>

        <form method="POST" action="{{ route('admin.settings.footer') }}" style="display:grid; gap:14px;">
            @csrf

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">عنوان قسم «عن المطعم» بالعربي</label>
                    <input class="input" name="footer_about_title" value="{{ old('footer_about_title', $siteConfig?->footer_about_title) }}">
                </div>
                <div>
                    <label class="label">عنوان قسم «عن المطعم» بالإنجليزي</label>
                    <input class="input" name="footer_about_title_en" value="{{ old('footer_about_title_en', $siteConfig?->footer_about_title_en) }}">
                </div>
            </div>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">نص «عن المطعم» بالعربي</label>
                    <textarea class="input" name="footer_about_text" rows="3">{{ old('footer_about_text', $siteConfig?->footer_about_text) }}</textarea>
                </div>
                <div>
                    <label class="label">نص «عن المطعم» بالإنجليزي</label>
                    <textarea class="input" name="footer_about_text_en" rows="3">{{ old('footer_about_text_en', $siteConfig?->footer_about_text_en) }}</textarea>
                </div>
            </div>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">عنوان «فروعنا» بالعربي</label>
                    <input class="input" name="footer_branches_title" value="{{ old('footer_branches_title', $siteConfig?->footer_branches_title) }}">
                </div>
                <div>
                    <label class="label">عنوان «فروعنا» بالإنجليزي</label>
                    <input class="input" name="footer_branches_title_en" value="{{ old('footer_branches_title_en', $siteConfig?->footer_branches_title_en) }}">
                </div>
            </div>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">عنوان «معلومات التواصل» بالعربي</label>
                    <input class="input" name="footer_contact_title" value="{{ old('footer_contact_title', $siteConfig?->footer_contact_title) }}">
                </div>
                <div>
                    <label class="label">عنوان «معلومات التواصل» بالإنجليزي</label>
                    <input class="input" name="footer_contact_title_en" value="{{ old('footer_contact_title_en', $siteConfig?->footer_contact_title_en) }}">
                </div>
            </div>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">عنوان «روابط سريعة» بالعربي</label>
                    <input class="input" name="footer_quick_links_title" value="{{ old('footer_quick_links_title', $siteConfig?->footer_quick_links_title) }}">
                </div>
                <div>
                    <label class="label">عنوان «روابط سريعة» بالإنجليزي</label>
                    <input class="input" name="footer_quick_links_title_en" value="{{ old('footer_quick_links_title_en', $siteConfig?->footer_quick_links_title_en) }}">
                </div>
            </div>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">نص حقوق النشر بالعربي</label>
                    <input class="input" name="footer_copyright_text" value="{{ old('footer_copyright_text', $siteConfig?->footer_copyright_text) }}">
                </div>
                <div>
                    <label class="label">نص حقوق النشر بالإنجليزي</label>
                    <input class="input" name="footer_copyright_text_en" value="{{ old('footer_copyright_text_en', $siteConfig?->footer_copyright_text_en) }}">
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ نصوص التذييل</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
