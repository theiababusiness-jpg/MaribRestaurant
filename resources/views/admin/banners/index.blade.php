<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة العروض - مطعم مأرب</title>

    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    @php $brandFont = \App\Support\SiteSettings::current()?->font_family; @endphp
    @if($brandFont && $brandFont !== 'system')<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family={{ match($brandFont) { 'cairo' => 'Cairo:wght@400;700;900', 'tajawal' => 'Tajawal:wght@400;700;900', 'plex' => 'IBM+Plex+Sans+Arabic:wght@400;600;700', 'rubik' => 'Rubik:wght@400;600;800', default => '' } }}&display=swap" rel="stylesheet">@endif
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
</head>
<body>

<div class="container" style="max-width:1100px; margin-top:20px;">

    <!-- كرت عنوان الصفحة -->
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">إدارة العروض</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">
                    إضافة وتعديل وتنظيم العروض الظاهرة في الموقع.
                </p>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a class="btn" href="{{ route('admin.banners.create') }}">+ إضافة عرض</a>
                <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
            </div>
        </div>

        <!-- رسالة نجاح -->
        @if(session('success'))
            <div class="alert alert--success" style="margin-top:12px;">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- إعدادات تشغيل السلايدر -->
    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">إعدادات العروض المتحركة</h3>
        <form method="POST" action="{{ route('admin.banners.slider-settings') }}" style="display:flex; gap:12px; flex-wrap:wrap; align-items:end;">
            @csrf
            <div style="flex:1; min-width:200px;">
                <label class="label">سرعة التبديل (بالثواني)</label>
                <input class="input" type="number" name="slider_autoplay_seconds" min="1" max="30" value="{{ old('slider_autoplay_seconds', $sliderSettings?->slider_autoplay_seconds ?? 3) }}">
            </div>
            <div style="flex:1; min-width:220px;">
                <label class="label">اتجاه الدوران</label>
                <select class="input" name="slider_direction">
                    <option value="next" {{ old('slider_direction', $sliderSettings?->slider_direction ?? 'next') === 'next' ? 'selected' : '' }}>للأمام (التالي يدخل من اليمين)</option>
                    <option value="prev" {{ old('slider_direction', $sliderSettings?->slider_direction ?? 'next') === 'prev' ? 'selected' : '' }}>للخلف (التالي يدخل من اليسار)</option>
                </select>
            </div>
            <button class="btn" type="submit">حفظ الإعدادات</button>
        </form>
    </div>

    <!-- جدول العروض -->
    <div class="card" style="margin-top:14px;">

        @if($banners->count() === 0)
            <p class="page-subtitle">لا توجد عروض حالياً.</p>
        @else
            <div style="overflow:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الصورة</th>
                            <th>العنوان</th>
                            <th>نوع الرابط</th>
                            <th>الحالة</th>
                            <th>الترتيب</th>
                            <th>المدة</th>
                            <th style="min-width:180px;">إجراءات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($banners as $banner)
                            <tr>
                                <td>{{ $banner->id }}</td>

                                <!-- الصورة -->
                                <td>
                                    @if(!empty($banner->image_path))
                                        <img
    src="{{ asset($banner->image_path) }}"
    style="width:80px; border-radius:6px; object-fit:cover;">



                                    @else
                                        —
                                    @endif
                                </td>

                                <!-- العنوان -->
                                <td>
                                    <strong>{{ $banner->title }}</strong>
                                    @if($banner->subtitle)
                                        <br>
                                        <small style="opacity:.7;">{{ $banner->subtitle }}</small>
                                    @endif
                                </td>

                                <!-- نوع الرابط -->
                                <td>
                                    @switch($banner->link_type)
                                        @case('product')
                                            <span class="badge badge--info">منتج</span>
                                            @break
                                        @case('menu')
                                            <span class="badge badge--primary">منيو</span>
                                            @break
                                        @default
                                            <span class="badge badge--off">بدون زر</span>
                                    @endswitch
                                </td>

                                <!-- الحالة -->
                                <td>
                                    @if($banner->is_active)
                                        <span class="badge badge--ok">مفعل</span>
                                    @else
                                        <span class="badge badge--off">معطل</span>
                                    @endif
                                </td>

                                <!-- الترتيب -->
                                <td>{{ $banner->sort_order }}</td>

                                <!-- المدة -->
                                <td style="font-size:13px; opacity:.85;">
                                    من:
                                    {{ $banner->start_at ? $banner->start_at->format('Y-m-d H:i') : '—' }}
                                    <br>
                                    إلى:
                                    {{ $banner->end_at ? $banner->end_at->format('Y-m-d H:i') : '—' }}
                                </td>

                                <!-- الإجراءات -->
                                <td>
                                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                        <a class="btn btn--small"
                                           href="{{ route('admin.banners.edit', $banner->id) }}">
                                            تعديل
                                        </a>

                                        <form
                                            action="{{ route('admin.banners.destroy', $banner->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('هل أنت متأكد من حذف العرض؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn--small"
                                                    type="submit"
                                                    style="background:red;">
                                                حذف
                                            </button>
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
