<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>العملاء - مطعم مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
</head>
<body>

<div class="container" style="max-width:1100px; margin-top:20px;">
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">العملاء</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">حسابات العملاء المسجلين في الموقع (منفصلة عن حسابات الإدارة والمهندس).</p>
            </div>
            <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
        </div>

        @if(session('success'))
            <div class="alert alert--success" style="margin-top:12px;">{{ session('success') }}</div>
        @endif
    </div>

    <div class="card" style="margin-top:14px;">
        <form method="GET" action="{{ route('admin.customers.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
            <div style="flex:1; min-width:220px;">
                <label class="label">بحث (اسم/بريد/جوال)</label>
                <input class="input" type="text" name="q" value="{{ request('q') }}">
            </div>
            <button class="btn" type="submit">بحث</button>
        </form>
    </div>

    <div class="card" style="margin-top:14px;">
        @if($customers->isEmpty())
            <p class="page-subtitle">لا يوجد عملاء مسجلون بعد.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>البريد</th>
                            <th>الجوال</th>
                            <th>الطلبات</th>
                            <th>الحالة</th>
                            <th style="min-width:180px;">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                            <tr>
                                <td>{{ $customer->id }}</td>
                                <td><strong>{{ $customer->name }}</strong></td>
                                <td dir="ltr">{{ $customer->email }}</td>
                                <td dir="ltr">{{ $customer->phone ?: '—' }}</td>
                                <td>{{ $customer->orders_count }}</td>
                                <td>
                                    @if($customer->is_active ?? true)
                                        <span class="badge badge--ok">مفعّل</span>
                                    @else
                                        <span class="badge badge--off">موقوف</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                        <a class="btn btn--small" href="{{ route('admin.customers.show', $customer) }}">عرض</a>
                                        <form method="POST" action="{{ route('admin.customers.toggle-active', $customer) }}">
                                            @csrf
                                            <button class="btn btn--small" type="submit" style="background:var(--secondary-color);">{{ ($customer->is_active ?? true) ? 'إيقاف' : 'تفعيل' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('حذف حساب العميل نهائيًّا؟ ستبقى طلباته السابقة دون ربط بالحساب.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn--small" type="submit" style="background:#b00020;">حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:12px;">{{ $customers->links() }}</div>
        @endif
    </div>
</div>

<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
