@extends('layouts.app')

@php
    use App\Support\FrontLang;
@endphp

@section('content')

{{--
    المنيو كصندوق منبثق (Sheet):
    - إذا يوجد q => عرض نتائج البحث (products)
    - إذا لا يوجد q => عرض دوائر التصنيفات + منتجات التصنيف المحدد
--}}

<div class="menu-sheet">
    <div class="menu-sheet__head">
        <h2 class="menu-sheet__title">{{ FrontLang::t('المنيو', 'Menu') }}</h2>
        <a class="menu-sheet__close" href="{{ route('home') }}" aria-label="{{ FrontLang::t('إغلاق', 'Close') }}">✕</a>
    </div>

    {{-- شريط البحث (دائما ظاهر) --}}
    <form class="menu-search" action="{{ route('menu.index') }}" method="GET">
        <input
            class="input dark-input"
            type="text"
            name="q"
            value="{{ $q ?? '' }}"
            placeholder="{{ FrontLang::t('ابحث عن طبق... (رز، دجاج، مشروبات)', 'Search for a dish... (rice, chicken, drinks)') }}"
            style="flex:1; min-width:200px;"
        >
        <button class="btn dark-btn" type="submit" style="min-width:auto;">
            {{ FrontLang::t('بحث', 'Search') }}
        </button>

        @if(isset($q) && $q !== '')
            <a class="btn btn--ghost dark-btn-ghost" href="{{ route('menu.index') }}" style="min-width:auto;">
                {{ FrontLang::t('مسح', 'Clear') }}
            </a>
        @endif
    </form>

    @if(isset($q) && $q !== '')
        {{-- نتائج البحث --}}
        <h3 class="card__title dark-text" style="margin-top:18px;">
            {{ FrontLang::t('نتائج البحث عن:', 'Search results for:') }} "{{ $q }}"
        </h3>

        @if(!isset($products) || $products->count() === 0)
            <p class="page-subtitle dark-text">
                {{ FrontLang::t('لا توجد نتائج مطابقة.', 'No matching results.') }}
            </p>
        @else
            <div class="menu-products">
                @foreach($products as $p)
                    @include('front.partials.product-row', ['p' => $p])
                @endforeach
            </div>
        @endif

    @else
        {{-- دوائر التصنيفات + منتجات التصنيف المحدد --}}
        @if(!isset($categories) || $categories->count() === 0)
            <p class="page-subtitle dark-text" style="margin-top:14px;">
                {{ FrontLang::t('لا توجد تصنيفات حاليا.', 'No categories available.') }}
            </p>
        @else
            <div class="menu-cats">
                @foreach($categories as $cat)
                    <a
                        class="menu-cat {{ ($activeCategorySlug ?? '') === $cat->slug ? 'is-active' : '' }}"
                        href="#cat-{{ $cat->slug }}"
                        data-cat-slug="{{ $cat->slug }}"
                    >
                        <span class="menu-cat__img">
                            @if(!empty($cat->cover_image))
                                <img src="{{ asset($cat->cover_image) }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'><rect width=\'100%25\' height=\'100%25\' fill=\'%23e5dbe5\'/><text x=\'50%25\' y=\'56%25\' font-size=\'52\' text-anchor=\'middle\'>🍽️</text></svg>'">
                            @else
                                🍽️
                            @endif
                        </span>
                        <span class="menu-cat__name">{{ FrontLang::db($cat->name, $cat->name_en ?? null) }}</span>
                    </a>
                @endforeach
            </div>

            {{-- أقسام المنتجات حسب التصنيف (صفحة واحدة قابلة للتمرير) --}}
            @php $hasAnyProducts = $categories->contains(fn ($category) => $category->products->count() > 0); @endphp

            @if(!$hasAnyProducts)
                <p class="page-subtitle dark-text">
                    {{ FrontLang::t('لا توجد منتجات حاليا.', 'No products available right now.') }}
                </p>
            @else
                @foreach($categories as $cat)
                    @if($cat->products->count() > 0)
                        <section class="menu-section" id="cat-{{ $cat->slug }}" data-cat-slug="{{ $cat->slug }}">
                            <h3 class="menu-section__title">{{ FrontLang::db($cat->name, $cat->name_en ?? null) }}</h3>
                            <div class="menu-products">
                                @include('front.partials.category-products', ['products' => $cat->products, 'mode' => $cat->display_mode ?? 'grid', 'gridClass' => 'menu-products'])@if(false)@foreach($cat->products as $p)
                                    @include('front.partials.product-row', ['p' => $p])
                                @endforeach
                            </div>
                        @endif</section>
                    @endif
                @endforeach
            @endif
        @endif
    @endif
</div>

@endsection
