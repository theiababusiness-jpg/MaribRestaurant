<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل تصنيف - مطعم مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    @php $brandFont = \App\Support\SiteSettings::current()?->font_family; @endphp
    @if($brandFont && $brandFont !== 'system')<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family={{ match($brandFont) { 'cairo' => 'Cairo:wght@400;700;900', 'tajawal' => 'Tajawal:wght@400;700;900', 'plex' => 'IBM+Plex+Sans+Arabic:wght@400;600;700', 'rubik' => 'Rubik:wght@400;600;800', default => '' } }}&display=swap" rel="stylesheet">@endif
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
</head>
<body>

<div class="container" style="max-width:780px; margin-top:20px;">

    <!-- عنوان الصفحة -->
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">تعديل تصنيف</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">حدّث البيانات ثم احفظ.</p>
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

    <!-- فورم التعديل -->
    <div class="card" style="margin-top:14px;">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" style="display:grid; gap:12px;">
            @csrf
            @method('PUT')

            <!-- name: اسم التصنيف -->
            <div>
                <label class="label">اسم التصنيف *</label>
                <input class="input" type="text" name="name" id="name"
                    value="{{ old('name', $category->name) }}" required>
            </div>

            <div>
                <label class="label">اسم التصنيف (EN)</label>

                <div style="display:flex; gap:8px;">
                    <input class="input" type="text" name="name_en" id="name_en"
                        value="{{ old('name_en', $category->name_en) }}">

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
                <textarea class="input" name="description" id="description" rows="4">
            {{ old('description', $category->description) }}</textarea>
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
                <small style="opacity:.7;">اتركها فارغة للإبقاء على الصورة الحالية. إذا لم توجد صورة ستظهر صورة أول منتج في التصنيف.</small>
                <img id="categoryImagePreview" src="{{ $category->image_path ? asset($category->image_path) : '' }}" alt="" style="{{ $category->image_path ? '' : 'display:none;' }} width:110px; height:110px; object-fit:cover; border-radius:50%; margin-top:8px;">
            </div>

            <!-- slug: رابط التصنيف -->
            <div>
                <label class="label">Slug</label>
                <input class="input" type="text" name="slug" value="{{ old('slug', $category->slug) }}">
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <!-- is_active: مفعل/غير مفعل -->
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }}>
                    <strong>مفعل</strong>
                </label>

                <!-- sort_order: ترتيب العرض -->
                <div style="flex:1; min-width:180px;">
                    <label class="label">ترتيب العرض</label>
                    <input class="input" type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0">
                </div>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:6px;">
                <button class="btn" type="submit">حفظ التعديل</button>
                <a class="btn btn--ghost" href="{{ route('admin.categories.index') }}">رجوع</a>
            </div>
        @php $dm = old('display_mode', $category->display_mode ?? 'grid'); @endphp<div style="margin:14px 0"><label class="label">طريقة عرض منتجات هذا القسم</label><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px">@foreach(['grid'=>['▦▦','عادي ثابت شبكي'],'marquee_right'=>['➡▦','متحرك يمينًا'],'marquee_left'=>['⬅▦','متحرك يسارًا'],'circular'=>['◎▦','دائري ثلاثي الأبعاد']] as $val=>$opt)<label style="border:2px solid #d8c4da;border-radius:14px;padding:12px;text-align:center;cursor:pointer"><input type="radio" name="display_mode" value="{{ $val }}" @checked($dm===$val)><div style="font-size:28px;color:#7a3e78;line-height:1.4">{{ $opt[0] }}</div><div>{{ $opt[1] }}</div></label>@endforeach</div></div></form>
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

<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
