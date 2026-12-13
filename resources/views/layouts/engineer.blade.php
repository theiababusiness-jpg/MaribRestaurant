<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>لوحة المهندس - مطعم مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
    <style>
        .engineer-nav{ display:flex; gap:14px; flex-wrap:wrap; align-items:center; }
        .engineer-nav a{ color:#fff; text-decoration:none; font-weight:700; opacity:.85; }
        .engineer-nav a:hover{ opacity:1; text-decoration:underline; }
        .swatch{ width:44px; height:44px; border-radius:12px; border:1px solid rgba(127,127,127,.35); box-shadow:0 6px 16px rgba(0,0,0,.12); display:inline-block; }
        .template-options{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
        @media (max-width:640px){ .template-options{ grid-template-columns:1fr; } }
        .template-option{ border:1px solid rgba(127,127,127,.3); border-radius:14px; padding:12px; cursor:pointer; display:block; }
        .template-option:hover{ border-color:var(--primary-color); }
        .template-preview{ height:74px; border-radius:10px; margin-bottom:10px; background:linear-gradient(135deg, rgba(155,92,152,.25), rgba(255,255,255,.15)); border:1px solid rgba(127,127,127,.25); position:relative; overflow:hidden; }
    </style>
</head>
<body>
<header class="admin-layout-head" style="background:var(--primary-color); color:#fff; padding:.7rem 1rem;">
    <div class="container" style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
        <strong>لوحة المهندس</strong>
        <nav class="engineer-nav">
            <a href="{{ route('engineer.dashboard') }}">نظرة عامة</a>
            <a href="{{ route('engineer.branding.edit') }}">الهوية البصرية</a>
            <a href="{{ route('engineer.template.edit') }}">قالب المنتجات</a>
            <a href="{{ route('engineer.home.edit') }}">الصفحة الرئيسية</a>
            <a href="{{ route('engineer.features.edit') }}">المميزات</a>
            <a href="{{ route('engineer.backup.index') }}">النسخ الاحتياطي</a>
        </nav>
        <form method="POST" action="{{ route('engineer.logout') }}">
            @csrf
            <button class="btn btn--small" type="submit" style="background:#b00020;">خروج</button>
        </form>
    </div>
</header>

<main class="container" style="margin-top:1rem; max-width:1100px;">
    @yield('content')
</main>

<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
@stack('scripts')
</body>
</html>
