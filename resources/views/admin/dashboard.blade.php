<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    @php $brandFont = \App\Support\SiteSettings::current()?->font_family; @endphp
    @if($brandFont && $brandFont !== 'system')<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family={{ match($brandFont) { 'cairo' => 'Cairo:wght@400;700;900', 'tajawal' => 'Tajawal:wght@400;700;900', 'plex' => 'IBM+Plex+Sans+Arabic:wght@400;600;700', 'rubik' => 'Rubik:wght@400;600;800', default => '' } }}&display=swap" rel="stylesheet">@endif
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
</head>
<body>
<div class="dashboard-wrap">
    <div class="card admin-card admin-page-head" style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:flex-start;">
        <h2 class="page-title" style="margin:0;">لوحة التحكم</h2>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn" type="submit" style="background:#b00020;">تسجيل الخروج</button>
        </form>
    </div>

    <div class="dashboard-grid">
        <a class="card dashboard-card admin-card" href="{{ route('admin.settings.index') }}">
            <div class="stat-title">إعدادات المدير</div>
            <div class="stat-value">⚙️</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.products.index') }}">
            <div class="stat-title">المنتجات</div>
            <div class="stat-value">{{ $productsCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.orders.index') }}">
            <div class="stat-title">الطلبات</div>
            <div class="stat-value">{{ $ordersCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.categories.index') }}">
            <div class="stat-title">التصنيفات</div>
            <div class="stat-value">{{ $categoriesCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.option_groups.index') }}">
            <div class="stat-title">التخصيصات</div>
            <div class="stat-value">{{ $groupsCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.banners.index') }}">
            <div class="stat-title">العروض</div>
            <div class="stat-value">{{ $bannersCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.contact.index') }}">
            <div class="stat-title">رسائل التواصل</div>
            <div class="stat-value">{{ $unreadMessagesCount }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.branches.index') }}">
            <div class="stat-title">الفروع</div>
            <div class="stat-value">{{ $branchesCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.customers.index') }}">
            <div class="stat-title">العملاء</div>
            <div class="stat-value">{{ $customersCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.reports.index') }}">
            <div class="stat-title">تقارير المبيعات</div>
            <div class="stat-value">{{ number_format((float) ($todayRevenue ?? 0), 0) }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.settings.home-page') }}">
            <div class="stat-title">بيانات الصفحة الرئيسية والفوتر</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.settings.socials-page') }}">
            <div class="stat-title">وسائل التواصل الاجتماعي</div>
        </a>
    </div>

    <div class="card admin-card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">آخر الطلبات</h3>

        @if($latestOrders->isEmpty())
            <p style="margin:0;">لا توجد طلبات بعد.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>العميل</th>
                            <th>الفرع</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>عرض</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestOrders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->branch?->name ?? '—' }}</td>
                                <td>{{ number_format((float) $order->total, 2) }} ريال</td>
                                <td>{{ $order->status }}</td>
                                <td>
                                    <a class="btn btn--small" href="{{ route('admin.orders.show', $order) }}">عرض</a>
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
