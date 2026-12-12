@php
    use App\Support\FrontLang;

    // المنتج يحتاج صفحة التفاصيل إذا: رسالة خاصة، أو أي مجموعة خيارات إجبارية
    // (is_required أو min_select أكبر من صفر) — وإلا يمكن إضافته مباشرة للسلة.
    $requiresDetails = !empty($p->has_special_message)
        || $p->optionGroups->contains(
            fn ($group) => $group->is_required || (int) ($group->min_select ?? 0) > 0
        );

    // منطق عرض السعر نفسه المستخدم سابقًا في بطاقات المنيو
    $displayPrice = null;
    if ((float) $p->price > 0) {
        $displayPrice = number_format((float) $p->price, 0);
    } elseif (!$p->has_special_message && $p->optionGroups->count() && $p->optionGroups->first()->options->count()) {
        $displayPrice = number_format((float) $p->optionGroups->first()->options->first()->price_delta, 0);
    }
@endphp

<article class="product-row">
    <a class="product-row__media" href="{{ route('product.show', $p) }}" aria-label="{{ FrontLang::db($p->name, $p->name_en ?? null) }}">
        @if(!empty($p->image_path))
            <img src="{{ asset($p->image_path) }}" alt="{{ FrontLang::db($p->name, $p->name_en ?? null) }}" loading="lazy">
        @else
            <span class="product-row__placeholder">🍽️</span>
        @endif
    </a>

    <div class="product-row__body">
        <h3 class="product-row__title">
            <a href="{{ route('product.show', $p) }}">{{ FrontLang::db($p->name, $p->name_en ?? null) }}</a>
        </h3>

        @if($p->description)
            <p class="product-row__desc">{{ FrontLang::db($p->description, $p->description_en ?? null) }}</p>
        @endif

        <div class="product-row__foot">
            <span class="product-row__price">
                @if($displayPrice !== null)
                    {{ $displayPrice }} {{ FrontLang::t('ريال', 'SAR') }}
                @else
                    {{ FrontLang::t('السعر عند الطلب', 'Ask cashier') }}
                @endif
            </span>

            @if($requiresDetails)
                <a class="pill-btn pill-btn--details" href="{{ route('product.show', $p) }}">
                    {{ FrontLang::t('تفاصيل الطلب', 'Order details') }}
                </a>
            @else
                {{-- إضافة مباشرة: بنفس الافتراضيات في صفحة المنتج
                     (أول خيار محدد مسبقًا في مجموعات الاختيار الواحد) --}}
                <form class="direct-add-form js-direct-add" action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                    <input type="hidden" name="qty" value="1">
                    @foreach($p->optionGroups as $group)
                        @if(!$group->is_multiple && $group->options->first())
                            <input type="hidden" name="options[]" value="{{ $group->options->first()->id }}">
                        @endif
                    @endforeach
                    <button type="submit" class="pill-btn pill-btn--add">
                        <span class="pill-btn__plus">+</span>
                        {{ FrontLang::t('إضافة', 'Add') }}
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
