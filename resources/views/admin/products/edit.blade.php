<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل منتج - مطعم مأرب</title>

    <!-- متغيرات الألوان -->
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <!-- تنسيق لوحة الإدارة -->
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    @php $brandFont = \App\Support\SiteSettings::current()?->font_family; @endphp
    @if($brandFont && $brandFont !== 'system')<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family={{ match($brandFont) { 'cairo' => 'Cairo:wght@400;700;900', 'tajawal' => 'Tajawal:wght@400;700;900', 'plex' => 'IBM+Plex+Sans+Arabic:wght@400;600;700', 'rubik' => 'Rubik:wght@400;600;800', default => '' } }}&display=swap" rel="stylesheet">@endif
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
</head>
<body>

<div class="container" style="max-width:780px; margin-top:20px;">

    <!-- العنوان -->
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">تعديل منتج</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">
                    حدّث بيانات المنتج ثم احفظ التعديلات.
                </p>
            </div>
            <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">رجوع إلى لوحة التحكم</a>
        </div>

        <!-- عرض أول خطأ إن وجد -->
        @if($errors->any())
            <div class="alert alert--danger" style="margin-top:12px;">
                {{ $errors->first() }}
            </div>
        @endif
    </div>

    <!-- فورم التعديل -->
    <div class="card" style="margin-top:14px;">
        <!-- enctype ضروري لرفع الصور -->
        <form 
            action="{{ route('admin.products.update', $product) }}" 
            method="POST" 
            enctype="multipart/form-data"
            style="display:grid; gap:12px;"
        >
            @csrf
            @method('PUT')

            <!-- اختيار التصنيف -->
            <div>
                <label class="label">التصنيف *</label>
                <select class="input" name="category_id" required>
                    <option value="">-- اختر التصنيف --</option>
                    @foreach($categories as $cat)
                        <option 
                            value="{{ $cat->id }}"
                            {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}
                        >
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- اسم المنتج -->
             <div>
                <label class="label">اسم المنتج *</label>
                <input
                    class="input"
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $product->name ?? '') }}"
                    required
                >
            </div>

            <div>
                <label class="label">اسم المنتج (EN)</label>

                <div style="display:flex; gap:8px;">
                    <input
                        class="input"
                        type="text"
                        name="name_en"
                        id="name_en"
                        value="{{ old('name_en', $product->name_en ?? '') }}"
                    >

                    <button
                        type="button"
                        class="btn translate-btn"
                        data-from="name"
                        data-to="name_en">
                        ترجمة تلقائية
                    </button>
                </div>
            </div>


            <div>
                <label class="label">الوصف</label>
                            <textarea
                                class="input"
                                name="description"
                                id="description"
                                rows="4"
                            >{{ old('description', $product->description ?? '') }}</textarea>
                        </div>

                        <div>
                            <label class="label">الوصف (EN)</label>

                            <button
                                type="button"
                                class="btn translate-btn"
                                data-from="description"
                                data-to="description_en"
                                style="margin-bottom:6px;">
                                ترجمة تلقائية
                            </button>

                            <textarea
                                class="input"
                                name="description_en"
                                id="description_en"
                                rows="4"
                            >{{ old('description_en', $product->description_en ?? '') }}</textarea>
                        </div>


            <!-- السعر -->
            <div>
                <label class="label">السعر (ريال) *</label>
                <input 
                    class="input" 
                    type="number" 
                    name="price" 
                    value="{{ old('price', $product->price) }}" 
                    min="0" 
                    step="0.01" 
                    required
                >
            </div>
                            
   <!-- تفعيل الرسالة الخاصة -->
<div>
    <div style="margin-top:12px;">

<label class="label">
تفعيل الرسالة الخاصة
</label>

<label class="toggle-switch">

<input type="hidden" name="has_special_message" value="0">

<input type="checkbox" name="has_special_message" value="1"
{{ old('has_special_message', $product->has_special_message) ? 'checked' : '' }}>

<span class="toggle-slider"></span>

</label>

<span class="dark-text" style="margin-right:8px;">
عند التفعيل لن يستطيع العميل طلب المنتج
</span>

</div>
</div>

<!-- الرسالة العربية -->
<div style="margin-top:10px;">
    <label class="label">الرسالة للعميل</label>
    <textarea
        class="input"
        name="special_message"
        id="special_message"
        placeholder="اكتب الرسالة التي ستظهر للعميل"
    >{{ old('special_message', $product->special_message) }}</textarea>
</div>

<!-- الرسالة الإنجليزية -->
<div>
    <label class="label">الرسالة (EN)</label>

    <div style="display:flex; gap:8px;">
        <textarea
            class="input"
            name="special_message_en"
            id="special_message_en"
        >{{ old('special_message_en', $product->special_message_en) }}</textarea>

        <button 
            type="button" 
            class="btn translate-btn"
            data-from="special_message"
            data-to="special_message_en"
        >
            ترجمة تلقائية
        </button>
    </div>
</div>

            <!-- slug -->
            <div>
                <label class="label">Slug</label>
                <input 
                    class="input" 
                    type="text" 
                    name="slug" 
                    value="{{ old('slug', $product->slug) }}"
                >
                <small style="opacity:.7;">
                    الرابط الظاهر في المتصفح (يمكن تركه كما هو).
                </small>
            </div>

            <!-- صورة المنتج الحالية -->
            @if($product->image_path)
                <div>
                    <label class="label">الصورة الحالية</label>
                    <img 
                        src="/{{ $product->image_path }}" 
                        alt="صورة المنتج"
                        style="width:120px; height:120px; object-fit:cover; border-radius:14px; border:1px solid rgba(0,0,0,.1);"
                    >
                </div>
            @endif

            <!-- تغيير الصورة -->
            <div>
                <label class="label">تغيير الصورة (اختياري)</label>
                <input 
                    class="input" 
                    type="file" 
                    name="image" 
                    accept="image/*"
                >
                <small style="opacity:.7;">
                    jpg / png / webp – حد أقصى 2MB.
                </small>
            </div>

            <!-- مفعل + ترتيب -->
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <!-- مفعل -->
                <label style="display:flex; align-items:center; gap:8px;">
                    <input 
                        type="checkbox" 
                        name="is_active" 
                        value="1"
                        {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                    >
                    <strong>مفعل</strong>
                </label>
<div class="most-ordered-box" style="grid-column:1/-1;background:#f3efff;border:2px solid #7c3aed;border-radius:14px;padding:16px 18px;margin:6px 0;">
<style>
.most-ordered-switch{appearance:none!important;-webkit-appearance:none!important;width:68px!important;height:38px!important;min-width:68px;border-radius:999px!important;background:#cbd5e1!important;position:relative;cursor:pointer;transition:background .2s ease;outline:none;border:none!important;box-shadow:inset 0 0 0 2px rgba(0,0,0,.08);vertical-align:middle}
.most-ordered-switch::before{content:"";position:absolute;top:4px;left:4px;width:30px;height:30px;border-radius:50%;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,.35);transition:transform .2s ease}
.most-ordered-switch:checked{background:#7c3aed!important}
.most-ordered-switch:checked::before{transform:translateX(30px)}
.most-ordered-switch:focus-visible{box-shadow:0 0 0 4px rgba(124,58,237,.35)}
</style>
<label for="is_most_ordered" style="display:flex;align-items:center;gap:16px;cursor:pointer;margin:0;">
<input type="hidden" name="is_most_ordered" value="0">
<input type="checkbox" id="is_most_ordered" name="is_most_ordered" value="1" class="most-ordered-switch" @checked(old('is_most_ordered', $product->is_most_ordered ?? false))>
<span style="display:flex;flex-direction:column;gap:2px;"><strong style="font-size:19px;color:#4c1d95;">إضافة إلى الأكثر طلبًا</strong><small style="font-size:14px;color:#6d28d9;">فعّل الزر ليظهر هذا المنتج في قسم الأكثر طلبًا</small></span>
</label>
</div>

                <!-- ترتيب العرض -->
                <div style="flex:1; min-width:180px;">
                    <label class="label">ترتيب العرض</label>
                    <input 
                        class="input" 
                        type="number" 
                        name="sort_order" 
                        value="{{ old('sort_order', $product->sort_order) }}" 
                        min="0"
                    >
                </div>
            </div>
            <!-- ربط التخصيصات بالمنتج -->
            <div class="card" style="margin-top:14px;">
                <h3 class="page-title" style="margin:0; font-size:18px;">تخصيصات المنتج</h3>
                <p class="page-subtitle" style="margin:6px 0 0;">اختر مجموعات التخصيصات التي تظهر داخل صفحة المنتج.</p>

                @if(isset($allGroups) && $allGroups->count() > 0)
                    <div style="display:grid; gap:10px; margin-top:12px;">
                        @foreach($allGroups as $g)
                            <!-- isChecked: هل هذه المجموعة مرتبطة حاليا بالمنتج -->
                            @php
                                $isChecked = in_array($g->id, $attachedIds ?? []);
                                $sortVal = $attachedSortMap[$g->id] ?? 0;
                            @endphp

                            <div style="display:flex; align-items:center; flex-wrap:wrap; justify-content:space-between; gap:10px; border:1px solid rgba(0,0,0,.08); padding:12px; border-radius:14px;">
                                <label style="display:flex; align-items:center; gap:10px; margin:0;">
                                    <!-- option_groups[]: ids المجموعات المحددة -->
                                    <input type="checkbox" name="option_groups[]" value="{{ $g->id }}" {{ $isChecked ? 'checked' : '' }}>
                                <strong>
                                    {{ $g->name }}

                                    @if(!empty($g->admin_note))
                                        <span style="opacity:.7;">
                                            ({{ $g->admin_note }})
                                        </span>
                                    @endif
                                </strong>                                    <small style="opacity:.7;">
                                        {{ $g->is_required ? 'اجباري' : 'اختياري' }} • {{ $g->is_multiple ? 'متعدد' : 'اختيار واحد' }}
                                    </small>
                                </label>

                                <div style="display:flex; align-items:center; gap:10px;">
                                    <span style="opacity:.7;">ترتيب</span>
                                    <!-- group_sorts[ID]: رقم ترتيب ظهور المجموعة داخل صفحة المنتج -->
                                    <input class="input" style="width:110px; padding:10px 12px;" type="number" name="group_sorts[{{ $g->id }}]" value="{{ $sortVal }}" min="0">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="margin-top:12px; opacity:.8;">لا توجد مجموعات تخصيصات حاليا.</p>
                @endif
            </div>

            <!-- أزرار -->
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:6px;">
                <button class="btn" type="submit">
                    حفظ التعديل
                </button>

                <a class="btn btn--ghost" href="{{ route('admin.products.index') }}">
                    رجوع
                </a>
            </div>

        </form>
    </div>

</div>
<script src="{{ asset('js/auto-translate.js') }}"></script>
<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
