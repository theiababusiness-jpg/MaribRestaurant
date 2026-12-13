<!DOCTYPE html>
<html lang="{{ app()->getLocale() ?? 'ar' }}">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.admin_panel') }} - {{ __('messages.site_title') }}</title>
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
</head>
<body dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <!-- Admin header -->
    <header class="admin-layout-head" style="background-color: var(--primary-color); color: white; padding: .6rem 1rem;">
        <div class="container">
            <h1>{{ __('messages.admin_panel') }}</h1>
        </div>
    </header>

    <!-- Admin navigation -->
    <nav class="container" style="margin-top: 1rem;">
        <a href="{{ route('admin.dashboard') }}">{{ __('messages.dashboard') }}</a> |
        <a href="{{ route('admin.products.index') }}">{{ __('messages.products') }}</a>
    </nav>

    <!-- Main admin content -->
    <main class="container" style="margin-top: 1rem;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer style="background-color: var(--secondary-color); color: white; padding: 1rem; margin-top: 2rem;">
        <div class="container">
            <p>&copy; {{ date('Y') }} {{ __('messages.site_title') }}.</p>
        </div>
    </footer>
    <script src="{{ asset('js/auto-translate.js') }}"></script>
    <script src="/js/admin.js"></script>
    <script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
    <script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>