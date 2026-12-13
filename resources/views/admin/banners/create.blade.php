<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة عرض - مأرب</title>

    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
    @php $brandFont = \App\Support\SiteSettings::current()?->font_family; @endphp
    @if($brandFont && $brandFont !== 'system')<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family={{ match($brandFont) { 'cairo' => 'Cairo:wght@400;700;900', 'tajawal' => 'Tajawal:wght@400;700;900', 'plex' => 'IBM+Plex+Sans+Arabic:wght@400;600;700', 'rubik' => 'Rubik:wght@400;600;800', default => '' } }}&display=swap" rel="stylesheet">@endif
    <style>:root{--primary-color:{{ \App\Support\SiteSettings::current()?->primary_color ?: '#7A3E78' }};--secondary-color:{{ \App\Support\SiteSettings::current()?->secondary_color ?: '#B05800' }};--accent-color:{{ \App\Support\SiteSettings::current()?->accent_color ?: '#C9A227' }};--font-sans:{{ match(\App\Support\SiteSettings::current()?->font_family) { 'cairo' => "'Cairo', sans-serif", 'tajawal' => "'Tajawal', sans-serif", 'plex' => "'IBM Plex Sans Arabic', sans-serif", 'rubik' => "'Rubik', sans-serif", default => "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif" } }};--card-radius:{{ match(\App\Support\SiteSettings::current()?->border_radius_preset) { 'sharp' => '6px', 'round' => '28px', 'classic' => '12px', default => '18px' } }};--card-shadow:{{ match(\App\Support\SiteSettings::current()?->shadow_preset) { 'strong' => '0 18px 44px rgba(0,0,0,.18)', 'flat' => 'none', default => '0 10px 30px rgba(0,0,0,.08)' } }};}body.dark{--bg:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--background-color:{{ \App\Support\SiteSettings::current()?->dark_background_color ?: '#0f0f11' }};--card:{{ \App\Support\SiteSettings::current()?->dark_surface_color ?: '#1c1c21' }};}</style>
</head>
<body>

<div class="container" style="margin-top:20px; max-width:820px;">

    {{-- رأس الصفحة --}}
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">إضافة عرض</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">
                    أضف صورة وعنوان، ويمكنك تحديد مدة العرض وزر الانتقال.
                </p>
            </div>
            <a class="btn btn--ghost" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
        </div>

        @if($errors->any())
            <div class="alert alert--danger" style="margin-top:12px;">
                {{ $errors->first() }}
            </div>
        @endif
    </div>

    {{-- الفورم --}}
    <div class="card" style="margin-top:14px;">
        <form action="{{ route('admin.banners.store') }}"
              method="POST"
              enctype="multipart/form-data"
              style="display:grid; gap:12px;">

            @csrf

            {{-- صورة العرض --}}
            <div>
                <label class="label">صورة العرض *</label>
                <input class="input" type="file" name="image" accept="image/*" required>
                <small style="opacity:.7;">يفضل صورة أفقية (1200×500).</small>
            </div>

            {{-- العنوان --}}
            <div>
                <label class="label">العنوان</label>
                <input class="input"
                       type="text"
                       name="title"
                       id="title"
                       value="{{ old('title') }}">
            </div>

            <div>
                <label class="label">العنوان (EN)</label>
                <div style="display:flex; gap:8px;">
                    <input class="input"
                           type="text"
                           name="title_en"
                           id="title_en"
                           value="{{ old('title_en') }}">
                    <button type="button"
                            class="btn translate-btn"
                            data-from="title"
                            data-to="title_en">
                        ترجمة تلقائية
                    </button>
                </div>
            </div>

            {{-- العنوان الفرعي --}}
            <div>
                <label class="label">العنوان الفرعي</label>
                <textarea class="input"
                          name="subtitle"
                          id="subtitle">{{ old('subtitle') }}</textarea>
            </div>

            <div>
                <label class="label">العنوان الفرعي (EN)</label>
                <button type="button"
                        class="btn translate-btn"
                        data-from="subtitle"
                        data-to="subtitle_en"
                        style="margin-bottom:6px;">
                    ترجمة تلقائية
                </button>
                <textarea class="input"
                          name="subtitle_en"
                          id="subtitle_en">{{ old('subtitle_en') }}</textarea>
            </div>

            <hr style="opacity:.15;">

            {{-- مدة العرض --}}
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <div>
                    <label class="label">تاريخ بداية العرض</label>
                    <input class="input"
                           type="datetime-local"
                           name="start_at"
                           value="{{ old('start_at') }}">
                </div>

                <div>
                    <label class="label">تاريخ نهاية العرض</label>
                    <input class="input"
                           type="datetime-local"
                           name="end_at"
                           value="{{ old('end_at') }}">
                </div>
            </div>

            <small style="opacity:.7;">
                عند تحديد تاريخ نهاية، سيتم إيقاف العرض تلقائيًا بعد انتهائه.
            </small>

            <hr style="opacity:.15;">

            {{-- نوع زر الانتقال --}}
            <div>
                <label class="label">زر الانتقال (اختياري)</label>
                <select class="input" name="link_type" id="linkType">
                    <option value="none" {{ old('link_type','none')=='none'?'selected':'' }}>
                        بدون زر
                    </option>
                    <option value="menu" {{ old('link_type')=='menu'?'selected':'' }}>
                        يفتح المنيو
                    </option>
                    <option value="product" {{ old('link_type')=='product'?'selected':'' }}>
                        يفتح وجبة معينة
                    </option>
                </select>
            </div>

            {{-- اختيار المنتج --}}
            <div id="productBox" style="display:none;">
                <label class="label">اختر الوجبة</label>
                <select class="input" name="product_id">
                    <option value="">— اختر —</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}"
                            {{ old('product_id')==$p->id?'selected':'' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- نص الزر --}}
            <div id="btnTextBox">
                <label class="label">نص الزر</label>
                <input class="input"
                    type="text"
                    name="link_text"
                    id="link_text"
                    value="{{ old('link_text') }}">
            </div>

            <div>
                <label class="label">نص الزر (EN)</label>
                <div style="display:flex; gap:8px;">
                    <input class="input"
                        type="text"
                        name="link_text_en"
                        id="link_text_en"
                        value="{{ old('link_text_en') }}">
                    <button type="button"
                            class="btn translate-btn"
                            data-from="link_text"
                            data-to="link_text_en">
                        ترجمة تلقائية
                    </button>
                </div>
            </div>


            {{-- تفعيل --}}
            <label style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       {{ old('is_active',1) ? 'checked' : '' }}>
                <strong>مفعل</strong>
            </label>

            {{-- الترتيب --}}
            <div>
                <label class="label">ترتيب العرض</label>
                <input class="input"
                       type="number"
                       name="sort_order"
                       min="0"
                       value="{{ old('sort_order',0) }}">
            </div>

            {{-- أزرار --}}
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:6px;">
                <button class="btn" type="submit">حفظ</button>
                <a class="btn btn--ghost" href="{{ route('admin.banners.index') }}">رجوع</a>
            </div>

        </form>
    </div>
</div>

{{-- JS --}}
<script>
const linkType   = document.getElementById('linkType');
const productBox = document.getElementById('productBox');
const btnTextBox = document.getElementById('btnTextBox');

function syncLinkUI(){
    const v = linkType.value;
    productBox.style.display = (v === 'product') ? 'block' : 'none';
    btnTextBox.style.display = (v === 'menu' || v === 'product') ? 'block' : 'none';
}

linkType.addEventListener('change', syncLinkUI);
syncLinkUI();
</script>

<script src="{{ asset('js/auto-translate.js') }}"></script>

<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
