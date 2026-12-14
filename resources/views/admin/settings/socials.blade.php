<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وسائل التواصل الاجتماعي - مطعم مأرب</title>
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
                <h2 class="page-title" style="margin:0;">وسائل التواصل الاجتماعي</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">روابط الشبكات الظاهرة في تذييل الموقع ومفاتيح إظهارها.</p>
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
        <form method="POST" action="{{ route('admin.settings.socials') }}" style="display:grid; gap:14px;">
            @csrf

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">Facebook</label>
                    <input class="input" name="facebook_url" value="{{ old('facebook_url', $siteConfig?->facebook_url) }}">
                </div>
                <div>
                    <label class="label">Instagram</label>
                    <input class="input" name="instagram_url" value="{{ old('instagram_url', $siteConfig?->instagram_url) }}">
                </div>
                <div>
                    <label class="label">X</label>
                    <input class="input" name="x_url" value="{{ old('x_url', $siteConfig?->x_url) }}">
                </div>
                <div>
                    <label class="label">TikTok</label>
                    <input class="input" name="tiktok_url" value="{{ old('tiktok_url', $siteConfig?->tiktok_url) }}">
                </div>
                <div>
                    <label class="label">Snapchat</label>
                    <input class="input" name="snapchat_url" value="{{ old('snapchat_url', $siteConfig?->snapchat_url) }}">
                </div>
            </div>

            <div>
                <label class="label">إظهار أيقونات التواصل في تذييل الموقع</label>
                <div style="display:flex; gap:18px; flex-wrap:wrap; align-items:center;">
                    <label style="display:flex; align-items:center; gap:8px;">
                        <span class="toggle-switch"><input type="checkbox" name="show_facebook" value="1" {{ old('show_facebook', $siteConfig?->show_facebook ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                        <span>فيسبوك</span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px;">
                        <span class="toggle-switch"><input type="checkbox" name="show_instagram" value="1" {{ old('show_instagram', $siteConfig?->show_instagram ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                        <span>إنستغرام</span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px;">
                        <span class="toggle-switch"><input type="checkbox" name="show_x" value="1" {{ old('show_x', $siteConfig?->show_x ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                        <span>X</span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px;">
                        <span class="toggle-switch"><input type="checkbox" name="show_tiktok" value="1" {{ old('show_tiktok', $siteConfig?->show_tiktok ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                        <span>تيك توك</span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px;">
                        <span class="toggle-switch"><input type="checkbox" name="show_snapchat" value="1" {{ old('show_snapchat', $siteConfig?->show_snapchat ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                        <span>سناب شات</span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ وسائل التواصل</button>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 6px;">واتساب</h3>
        <p class="page-subtitle" style="margin:0 0 14px;">أرقام الواتساب الخاصة بالمطعم: رقم التواصل العام، ورقم استلام الطلبات في وضع «واتساب فقط».</p>
        <form method="POST" action="{{ route('admin.settings.whatsapp') }}" style="display:grid; gap:14px;">
            @csrf

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">رقم الواتساب العام (التواصل)</label>
                    <input class="input" name="whatsapp_number" dir="ltr" inputmode="tel" placeholder="9665xxxxxxxx" value="{{ old('whatsapp_number', $siteConfig?->whatsapp_number) }}">
                    <small style="opacity:.7;">يظهر في تذييل الموقع وزر الواتساب العائم وصفحات التواصل والمنتج.</small>
                </div>
                <div>
                    <label class="label">رقم واتساب استلام الطلبات</label>
                    <input class="input" name="whatsapp_order_number" dir="ltr" inputmode="tel" placeholder="9665xxxxxxxx" value="{{ old('whatsapp_order_number', $siteConfig?->whatsapp_order_number) }}">
                    <small style="opacity:.7;">يُرسَل إليه طلب العميل في وضع «واتساب فقط». اتركه فارغًا لاستخدام الرقم العام أعلاه.</small>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ أرقام الواتساب</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
