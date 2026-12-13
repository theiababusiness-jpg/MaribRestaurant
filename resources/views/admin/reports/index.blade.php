<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقارير المبيعات - مطعم مأرب</title>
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
                <h2 class="page-title" style="margin:0;">تقارير المبيعات</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">{{ $start->format('Y-m-d') }} ← {{ $end->format('Y-m-d') }} (الإيرادات تستبعد الملغاة وفاشلة الدفع)</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a class="btn btn--ghost" href="{{ route('admin.reports.export', ['start' => $start->format('Y-m-d'), 'end' => $end->format('Y-m-d')]) }}">تصدير الطلبات CSV</a>
                <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top:14px;">
        <form method="GET" action="{{ route('admin.reports.index') }}" style="display:flex; gap:12px; flex-wrap:wrap; align-items:end;">
            <div>
                <label class="label">من تاريخ</label>
                <input class="input" type="date" name="start" value="{{ $start->format('Y-m-d') }}">
            </div>
            <div>
                <label class="label">إلى تاريخ</label>
                <input class="input" type="date" name="end" value="{{ $end->format('Y-m-d') }}">
            </div>
            <button class="btn" type="submit">عرض التقرير</button>
        </form>
    </div>

    <div class="admin-grid" style="display:grid; margin-top:14px; grid-template-columns: repeat(4, minmax(0, 1fr)); gap:12px;">
        <div class="card">
            <div class="card__title" style="margin:0 0 6px;">إيرادات الفترة</div>
            <div style="font-size:26px; font-weight:800;">{{ number_format($revenue, 2) }}</div>
        </div>
        <div class="card">
            <div class="card__title" style="margin:0 0 6px;">الطلبات</div>
            <div style="font-size:26px; font-weight:800;">{{ $ordersCount }}</div>
        </div>
        <div class="card">
            <div class="card__title" style="margin:0 0 6px;">المنتجات المباعة</div>
            <div style="font-size:26px; font-weight:800;">{{ $itemsSold }}</div>
        </div>
        <div class="card">
            <div class="card__title" style="margin:0 0 6px;">متوسط قيمة الطلب</div>
            <div style="font-size:26px; font-weight:800;">{{ number_format($avgOrder, 2) }}</div>
        </div>
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">إيرادات وطلبات كل يوم</h3>
        @php
            $maxRevenue = max((float) ($daily->max('revenue') ?? 0), 1);
            $chartPoints = $daily->map(function ($row, $i) use ($daily, $maxRevenue) {
                $x = $daily->count() > 1 ? ($i * 700 / max($daily->count() - 1, 1)) : 0;
                $y = 150 - ((float) $row->revenue / $maxRevenue) * 135;
                return round($x, 1) . ',' . round($y, 1);
            })->implode(' ');
        @endphp
        @if($daily->isEmpty())
            <p class="page-subtitle">لا توجد بيانات في هذه الفترة.</p>
        @else
            <svg viewBox="0 0 720 170" style="width:100%; height:auto; display:block;" role="img" aria-label="رسم بياني للإيرادات اليومية">
                <polyline points="{{ $chartPoints }}" fill="none" stroke="var(--primary-color)" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>
                @foreach($daily as $i => $row)
                    @php
                        $x = $daily->count() > 1 ? ($i * 700 / max($daily->count() - 1, 1)) : 0;
                        $y = 150 - ((float) $row->revenue / $maxRevenue) * 135;
                    @endphp
                    <circle cx="{{ round($x,1) }}" cy="{{ round($y,1) }}" r="3.5" fill="var(--primary-color)"/>
                @endforeach
            </svg>
            <div style="display:flex; justify-content:space-between; font-size:12px; opacity:.75;">
                <span>{{ $daily->first()->day }}</span>
                <span>{{ $daily->last()->day }}</span>
            </div>
        @endif
    </div>

    <div class="admin-grid" style="display:grid; margin-top:14px; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:14px; align-items:start;">
        <div class="card">
            <h3 class="card__title" style="margin:0 0 10px;">حسب الفرع</h3>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>الفرع</th><th>الطلبات</th><th>الإيرادات</th></tr></thead>
                    <tbody>
                        @forelse($branchStats as $row)
                            <tr><td>{{ $row->label ?? 'غير محدد' }}</td><td>{{ $row->orders_count }}</td><td>{{ number_format((float) $row->revenue, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="3">لا توجد بيانات.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h3 class="card__title" style="margin:0 0 10px;">حسب الدفع / الحالة</h3>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>الطريقة</th><th>الطلبات</th><th>الإيرادات</th></tr></thead>
                    <tbody>
                        @forelse($paymentStats as $row)
                            <tr><td>{{ $row->label }}</td><td>{{ $row->orders_count }}</td><td>{{ number_format((float) $row->revenue, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="3">لا توجد بيانات.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">أفضل المنتجات</h3>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>المنتج</th><th>الكمية المباعة</th><th>الإيرادات</th></tr></thead>
                <tbody>
                    @forelse($topProducts as $row)
                        <tr><td>{{ $row->name }}</td><td>{{ $row->qty }}</td><td>{{ number_format((float) $row->revenue, 2) }}</td></tr>
                    @empty
                        <tr><td colspan="3">لا توجد بيانات.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
