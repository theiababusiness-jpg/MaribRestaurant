<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة خيار - مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
</head>
<body>

<div class="container" style="max-width:700px; margin-top:20px;">
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title">إضافة خيار</h2>
                <p class="page-subtitle">إضافة خيار داخل مجموعة: <strong>{{ $optionGroup->name }}

             </strong></p>
            </div>
            <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
        </div>

        @if($errors->any())
            <div class="alert alert--danger">{{ $errors->first() }}</div>
        @endif
    </div>

    <div class="card" style="margin-top:14px;">
        <form action="{{ route('admin.options.store', $optionGroup) }}" method="POST" style="display:grid; gap:12px;">
            @csrf

            <!-- اسم الخيار -->
            <div>
                <label class="label">اسم الخيار</label>
                <input class="input" type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label class="label">اسم الخيار (EN)</label>
                <div class="field-row">
                    <input class="input" type="text" name="name_en" id="name_en" value="{{ old('name_en') }}">
                    <button type="button" class="btn translate-btn" data-from="name" data-to="name_en">
                        ترجمة تلقائية
                    </button>
                </div>
            </div>

            <!-- فرق السعر -->
            <div>
                <label class="label">فرق السعر (ريال)</label>
                <input class="input" type="number" name="price_delta" value="{{ old('price_delta', 0) }}" step="0.01" required>
            </div>

            <!-- ترتيب -->
            <div>
                <label class="label">ترتيب الظهور</label>
                <input class="input" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ</button>
                <a class="btn btn--ghost" href="{{ route('admin.options.index', $optionGroup) }}">رجوع</a>
            </div>
        </form>
    </div>
</div>
<script src="{{ asset('js/auto-translate.js') }}"></script>

<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
