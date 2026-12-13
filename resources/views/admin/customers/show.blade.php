<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بيانات العميل - مطعم مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
</head>
<body>

<div class="container" style="max-width:900px; margin-top:20px;">
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">{{ $user->name }}</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">{{ $user->email }} — عميل من {{ optional($user->created_at)->format('Y-m-d') }}</p>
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
        <h3 class="card__title" style="margin:0 0 12px;">بيانات الحساب</h3>
        <form method="POST" action="{{ route('admin.customers.update', $user) }}" style="display:grid; gap:12px;">
            @csrf
            @method('PUT')

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">الاسم *</label>
                    <input class="input" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div>
                    <label class="label">البريد الإلكتروني *</label>
                    <input class="input" type="email" name="email" dir="ltr" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>

            <div>
                <label class="label">رقم الجوال</label>
                <input class="input" type="tel" name="phone" dir="ltr" value="{{ old('phone', $user->phone) }}">
            </div>

            <label style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                <strong>الحساب مفعّل (يمكنه تسجيل الدخول)</strong>
            </label>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ البيانات</button>
                <a class="btn btn--ghost" href="{{ route('admin.customers.index') }}">رجوع للعملاء</a>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">عناوين العميل</h3>
        @forelse($user->addresses as $address)
            <p style="margin:0 0 6px;">
                <strong>{{ $address->label ?: 'عنوان' }}</strong>
                @if($address->is_default)<span class="badge badge--ok">افتراضي</span>@endif
                — {{ $address->address }}
            </p>
        @empty
            <p class="page-subtitle">لا توجد عناوين محفوظة.</p>
        @endforelse
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">أحدث الطلبات</h3>
        @forelse($user->orders as $order)
            <p style="margin:0 0 6px;">
                <a href="{{ route('admin.orders.show', $order) }}" dir="ltr">{{ $order->code }}</a>
                — {{ optional($order->created_at)->format('Y-m-d') }} — {{ $order->status }} — {{ number_format((float) $order->total, 2) }}
            </p>
        @empty
            <p class="page-subtitle">لا توجد طلبات بعد.</p>
        @endforelse
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">المفضلة ({{ $user->favoriteProducts->count() }})</h3>
        @forelse($user->favoriteProducts as $product)
            <p style="margin:0 0 6px;">{{ $product->name }}</p>
        @empty
            <p class="page-subtitle">لا توجد منتجات مفضلة.</p>
        @endforelse
    </div>
</div>

<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
