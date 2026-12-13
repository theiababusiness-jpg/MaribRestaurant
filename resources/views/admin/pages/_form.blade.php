<div>
    <label class="label">رابط الصفحة (Slug) *</label>
    <input class="input" type="text" name="slug" dir="ltr" value="{{ old('slug', $page->slug ?? '') }}" placeholder="about-us" required>
    <small style="opacity:.7;">يظهر في العنوان: /page/{slug} — أحرف إنجليزية وأرقام وشرطات فقط.</small>
</div>

<div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
    <div>
        <label class="label">العنوان بالعربي *</label>
        <input class="input" type="text" name="title_ar" value="{{ old('title_ar', $page->title_ar ?? '') }}" required>
    </div>
    <div>
        <label class="label">العنوان بالإنجليزي</label>
        <input class="input" type="text" name="title_en" value="{{ old('title_en', $page->title_en ?? '') }}">
    </div>
</div>

<div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
    <div>
        <label class="label">المحتوى بالعربي</label>
        <textarea class="input" name="content_ar" rows="8">{{ old('content_ar', $page->content_ar ?? '') }}</textarea>
    </div>
    <div>
        <label class="label">المحتوى بالإنجليزي</label>
        <textarea class="input" name="content_en" rows="8">{{ old('content_en', $page->content_en ?? '') }}</textarea>
    </div>
</div>

<div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
    <div>
        <label class="label">عنوان SEO بالعربي (اختياري)</label>
        <input class="input" name="meta_title_ar" value="{{ old('meta_title_ar', $page->meta_title_ar ?? '') }}">
    </div>
    <div>
        <label class="label">عنوان SEO بالإنجليزي (اختياري)</label>
        <input class="input" name="meta_title_en" value="{{ old('meta_title_en', $page->meta_title_en ?? '') }}">
    </div>
</div>

<div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
    <div>
        <label class="label">وصف SEO بالعربي (اختياري)</label>
        <textarea class="input" name="meta_description_ar" rows="2">{{ old('meta_description_ar', $page->meta_description_ar ?? '') }}</textarea>
    </div>
    <div>
        <label class="label">وصف SEO بالإنجليزي (اختياري)</label>
        <textarea class="input" name="meta_description_en" rows="2">{{ old('meta_description_en', $page->meta_description_en ?? '') }}</textarea>
    </div>
</div>

<div style="display:flex; gap:18px; flex-wrap:wrap; align-items:center;">
    <label style="display:flex; align-items:center; gap:8px;">
        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $page->is_published ?? true) ? 'checked' : '' }}>
        <strong>منشورة</strong>
    </label>
    <label style="display:flex; align-items:center; gap:8px;">
        <input type="checkbox" name="show_in_footer" value="1" {{ old('show_in_footer', $page->show_in_footer ?? false) ? 'checked' : '' }}>
        <strong>إظهار في التذييل</strong>
    </label>
    <div style="min-width:160px;">
        <label class="label">ترتيب الظهور</label>
        <input class="input" type="number" name="sort_order" min="0" value="{{ old('sort_order', $page->sort_order ?? 0) }}">
    </div>
</div>
