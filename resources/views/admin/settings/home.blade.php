<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بيانات الصفحة الرئيسية - مطعم مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
</head>
<body>

<div class="container" style="max-width:780px; margin-top:20px;">
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">بيانات الصفحة الرئيسية</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">عنوان ووصف الصفحة الرئيسية في محركات البحث والمشاركة.</p>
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
        <form method="POST" action="{{ route('admin.settings.site') }}" style="display:grid; gap:14px;">
            @csrf

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">عنوان الصفحة الرئيسية بالعربي</label>
                    <input class="input" name="home_meta_title" value="{{ old('home_meta_title', $siteConfig?->home_meta_title) }}">
                </div>
                <div>
                    <label class="label">عنوان الصفحة الرئيسية بالإنجليزي</label>
                    <input class="input" name="home_meta_title_en" value="{{ old('home_meta_title_en', $siteConfig?->home_meta_title_en) }}">
                </div>
            </div>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">وصف الصفحة الرئيسية بالعربي</label>
                    <textarea class="input" name="home_meta_description" rows="3">{{ old('home_meta_description', $siteConfig?->home_meta_description) }}</textarea>
                </div>
                <div>
                    <label class="label">وصف الصفحة الرئيسية بالإنجليزي</label>
                    <textarea class="input" name="home_meta_description_en" rows="3">{{ old('home_meta_description_en', $siteConfig?->home_meta_description_en) }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ بيانات الصفحة الرئيسية</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
