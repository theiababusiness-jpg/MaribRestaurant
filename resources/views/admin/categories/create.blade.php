<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة تصنيف - مطعم مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
</head>
<body>

<div class="container" style="max-width:780px; margin-top:20px;">

    <!-- عنوان الصفحة -->
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">إضافة تصنيف</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">املأ البيانات ثم احفظ.</p>
            </div>
            <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
        </div>

        <!-- عرض أول خطأ -->
        @if($errors->any())
            <div class="alert alert--danger" style="margin-top:12px;">
                {{ $errors->first() }}
            </div>
        @endif
    </div>

    <!-- فورم الإضافة -->
    <div class="card" style="margin-top:14px;">
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" style="display:grid; gap:12px;">
            @csrf

            <!-- name: اسم التصنيف -->
            <div>
                <label class="label">اسم التصنيف *</label>
                <input class="input" type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label class="label">اسم التصنيف (EN)</label>

                <div style="display:flex; gap:8px;">
                    <input class="input" type="text" name="name_en" id="name_en" value="{{ old('name_en') }}">

                    <button type="button"
                            class="btn translate-btn"
                            data-from="name"
                            data-to="name_en">
                        ترجمة تلقائية
                    </button>
                </div>
            </div>

            <div>
                <label class="label">الوصف</label>
                <textarea class="input" name="description" id="description" rows="4">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="label">الوصف (EN)</label>

                <button type="button"
                        class="btn translate-btn"
                        data-from="description"
                        data-to="description_en"
                        style="margin-bottom:6px;">
                    ترجمة تلقائية
                </button>

                <textarea class="input" name="description_en" id="description_en" rows="4">{{ old('description_en') }}</textarea>
            </div>



            <!-- image: صورة التصنيف -->
            <div>
                <label class="label">صورة التصنيف (اختياري)</label>
                <input class="input" type="file" name="image" accept="image/*" onchange="previewCategoryImage(this)">
                <small style="opacity:.7;">تظهر كصورة الدائرة في المنيو والصفحة الرئيسية. إذا لم تختر صورة ستظهر صورة أول منتج في التصنيف.</small>
                <img id="categoryImagePreview" src="" alt="" style="display:none; width:110px; height:110px; object-fit:cover; border-radius:50%; margin-top:8px;">
            </div>

            <!-- slug: رابط التصنيف -->
            <div>
                <label class="label">Slug (اختياري)</label>
                <input class="input" type="text" name="slug" value="{{ old('slug') }}" placeholder="main-dishes">
                <small style="opacity:.7;">إذا تركته فارغ سيتم توليده تلقائيا.</small>
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <!-- is_active: مفعل/غير مفعل -->
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <strong>مفعل</strong>
                </label>

                <!-- sort_order: ترتيب العرض -->
                <div style="flex:1; min-width:180px;">
                    <label class="label">ترتيب العرض</label>
                    <input class="input" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                </div>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:6px;">
                <button class="btn" type="submit">حفظ</button>
                <a class="btn btn--ghost" href="{{ route('admin.categories.index') }}">رجوع</a>
            </div>
        </form>
    </div>

</div>
<script src="{{ asset('js/auto-translate.js') }}"></script>
<script>
function previewCategoryImage(input) {
    const img = document.getElementById('categoryImagePreview');
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function (e) { img.src = e.target.result; img.style.display = 'block'; };
    reader.readAsDataURL(input.files[0]);
}
</script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>