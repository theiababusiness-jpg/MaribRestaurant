@php
    use App\Support\FrontLang;

    // المنتج يحتاج صفحة التفاصيل إذا: رسالة خاصة، أو أي مجموعة خيارات إجبارية
    // (is_required أو min_select أكبر من صفر) — وإلا يمكن إضافته مباشرة للسلة.
    $orderingEnabled = $siteSettings?->enable_online_ordering ?? true;

    $requiresDetails = !$orderingEnabled || !empty($p->has_special_message)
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

<article class="product-row" data-fav-card="{{ $p->id }}"><button type="button" class="fav-btn" data-fav-toggle="{{ $p->id }}" aria-pressed="false" aria-label="{{ FrontLang::t('المفضلة', 'Favorite') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7.5-4.7-10-9.3C.4 8.6 2.3 5 5.7 5c2 0 3.4 1.1 4.3 2.4h4C15 6.1 16.4 5 18.3 5c3.4 0 5.3 3.6 3.7 6.7C19.5 16.3 12 21 12 21z" transform="scale(.92) translate(1 0)"/></svg></button>
    <a class="product-row__media" href="{{ route('product.show', $p) }}" aria-label="{{ FrontLang::db($p->name, $p->name_en ?? null) }}">
        @if(!empty($p->image_path))
            <img src="{{ asset($p->image_path) }}" alt="{{ FrontLang::db($p->name, $p->name_en ?? null) }}" loading="lazy" onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'><rect width=\'100%25\' height=\'100%25\' fill=\'%23e5dbe5\'/><text x=\'50%25\' y=\'56%25\' font-size=\'52\' text-anchor=\'middle\'>🍽️</text></svg>'">
        @else
            <span class="product-row__placeholder">🍽️</span>
        @endif
    </a>

    <div class="product-row__body">
        <h3 class="product-row__title">
            <a href="{{ route('product.show', $p) }}">{{ FrontLang::db($p->name, $p->name_en ?? null) }}</a>
        </h3>@if(!empty($p->name_en))<p class="product-row__en">{{ $p->name_en }}</p>@endif

        @if($p->description)
            <p class="product-row__desc">{{ FrontLang::db($p->description, $p->description_en ?? null) }}</p>
        @endif

        <div class="product-row__foot">@if($displayPrice !== null)<span class="product-row__price">{{ $displayPrice }} <small>{{ FrontLang::t('ريال', 'SAR') }}</small></span>@endif
            @if($requiresDetails)
                <a class="pill-btn pill-btn--details" href="{{ route('product.show', $p) }}">
                    <span>{{ FrontLang::t('تفاصيل الطلب', 'Order details') }}</span>
                    @if($displayPrice !== null)
                        <span class="pill-btn__price">{{ $displayPrice }} {{ FrontLang::t('ريال', 'SAR') }}</span>
                    @endif
                    <span class="pill-btn__chev" aria-hidden="true">‹</span>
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
                    <button type="submit" class="pill-btn pill-btn--add" aria-label="{{ FrontLang::t('إضافة إلى السلة', 'Add to cart') }}">
                        <span>+ {{ FrontLang::t('أضف للسلة', 'Add to cart') }}</span>
                        @if($displayPrice !== null)
                            <span class="pill-btn__price">{{ $displayPrice }} {{ FrontLang::t('ريال', 'SAR') }}</span>
                        @endif
                        <span class="pill-btn__plus" aria-hidden="true">+</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
