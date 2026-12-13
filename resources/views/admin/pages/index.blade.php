<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحات الموقع - مطعم مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    @php $brandFont = \App\Support\SiteSettings::current()?->font_family; @endphp
    @if($brandFont && $brandFont !== 'system')<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family={{ match($brandFont) { 'cairo' => 'Cairo:wght@400;700;900', 'tajawal' => 'Tajawal:wght@400;700;900', 'plex' => 'IBM+Plex+Sans+Arabic:wght@400;600;700', 'rubik' => 'Rubik:wght@400;600;800', default => '' } }}&display=swap" rel="stylesheet">@endif
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
</head>
<body>

<div class="container" style="max-width:1100px; margin-top:20px;">
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">صفحات الموقع</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">صفحات ديناميكية (من نحن، سياسات، أسئلة شائعة...) تظهر في التذييل عند تفعيل «إظهار في التذييل».</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a class="btn" href="{{ route('admin.pages.create') }}">+ إضافة صفحة</a>
                <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert--success" style="margin-top:12px;">{{ session('success') }}</div>
        @endif
    </div>

    <div class="card" style="margin-top:14px;">
        @if($pages->count() === 0)
            <p class="page-subtitle">لا توجد صفحات حاليًا.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>الرابط</th>
                            <th>منشور</th>
                            <th>في التذييل</th>
                            <th>ترتيب</th>
                            <th style="min-width:160px;">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pages as $page)
                            <tr>
                                <td><strong>{{ $page->title_ar }}</strong></td>
                                <td dir="ltr">{{ $page->slug }}</td>
                                <td>
                                    @if($page->is_published)
                                        <span class="badge badge--ok">نعم</span>
                                    @else
                                        <span class="badge badge--off">لا</span>
                                    @endif
                                </td>
                                <td>{{ $page->show_in_footer ? 'نعم' : 'لا' }}</td>
                                <td>{{ $page->sort_order }}</td>
                                <td>
                                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                        <a class="btn btn--small" href="{{ route('admin.pages.edit', $page) }}">تعديل</a>
                                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" onsubmit="return confirm('تأكيد حذف الصفحة؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn--small" type="submit" style="background:var(--secondary-color);">حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
