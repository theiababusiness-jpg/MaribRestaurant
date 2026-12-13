<div>
    <label class="label">كود الكوبون *</label>
    <input class="input" type="text" name="code" dir="ltr" value="{{ old('code', $coupon->code ?? '') }}" required>
</div>

<div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
    <div>
        <label class="label">نوع الخصم</label>
        <select class="input" name="type">
            <option value="percent" {{ old('type', $coupon->type ?? 'percent') === 'percent' ? 'selected' : '' }}>نسبة مئوية %</option>
            <option value="fixed" {{ old('type', $coupon->type ?? '') === 'fixed' ? 'selected' : '' }}>مبلغ ثابت</option>
        </select>
    </div>
    <div>
        <label class="label">قيمة الخصم *</label>
        <input class="input" type="number" name="value" step="0.01" min="0.01" value="{{ old('value', $coupon->value ?? '') }}" required>
    </div>
</div>

<div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
    <div>
        <label class="label">الحد الأدنى للطلب (اختياري)</label>
        <input class="input" type="number" name="min_order_amount" step="0.01" min="0" value="{{ old('min_order_amount', $coupon->min_order_amount ?? '') }}">
    </div>
    <div>
        <label class="label">الحد الأقصى للاستخدام الكلي (اختياري)</label>
        <input class="input" type="number" name="max_uses" min="1" value="{{ old('max_uses', $coupon->max_uses ?? '') }}">
    </div>
</div>

<div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
    <div>
        <label class="label">يبدأ من (اختياري)</label>
        <input class="input" type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($coupon) && $coupon->starts_at ? $coupon->starts_at->format('Y-m-d\TH:i') : '') }}">
    </div>
    <div>
        <label class="label">ينتهي عند (اختياري)</label>
        <input class="input" type="datetime-local" name="ends_at" value="{{ old('ends_at', isset($coupon) && $coupon->ends_at ? $coupon->ends_at->format('Y-m-d\TH:i') : '') }}">
    </div>
</div>

<div>
    <label class="label">الحد لكل عميل (اختياري)</label>
    <input class="input" type="number" name="per_customer_limit" min="1" value="{{ old('per_customer_limit', $coupon->per_customer_limit ?? '') }}">
    <small style="opacity:.7;">يُحتسب بالحساب إن سجّل العميل، وبرقم الجوال للضيوف.</small>
</div>

<div style="display:flex; gap:18px; flex-wrap:wrap; align-items:center;">
    <label style="display:flex; align-items:center; gap:8px;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon->is_active ?? true) ? 'checked' : '' }}>
        <strong>مفعّل</strong>
    </label>
    <label style="display:flex; align-items:center; gap:8px;">
        <input type="checkbox" name="first_order_only" value="1" {{ old('first_order_only', $coupon->first_order_only ?? false) ? 'checked' : '' }}>
        <strong>الطلب الأول فقط</strong>
    </label>
</div>

<div>
    <label class="label">منتجات محددة (اختياري — اترك فارغًا للجميع)</label>
    <select class="input" name="applicable_product_ids[]" multiple size="5">
        @foreach($products as $product)
            <option value="{{ $product->id }}" {{ in_array($product->id, old('applicable_product_ids', $coupon->applicable_product_ids ?? [])) ? 'selected' : '' }}>{{ $product->name }}</option>
        @endforeach
    </select>
</div>

<div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
    <div>
        <label class="label">تصنيفات محددة (اختياري)</label>
        <select class="input" name="applicable_category_ids[]" multiple size="5">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ in_array($category->id, old('applicable_category_ids', $coupon->applicable_category_ids ?? [])) ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label">فروع محددة (اختياري)</label>
        <select class="input" name="applicable_branch_ids[]" multiple size="5">
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" {{ in_array($branch->id, old('applicable_branch_ids', $coupon->applicable_branch_ids ?? [])) ? 'selected' : '' }}>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
</div>
