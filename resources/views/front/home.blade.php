@extends('layouts.app')

@section('content')

@php
use App\Support\FrontLang;
use Carbon\Carbon;
@endphp


<div class="home-sections">
@if(in_array('hero', $homeSections))
<!-- =========================
     HERO (خلفية + ترحيب + بحث)
-->
@include('front.partials.hero')
@endif

@if(in_array('intro', $homeSections))
<div class="section-head value-card" style="order:{{ $homeSectionOrder['intro'] ?? 2 }}">

    <h2 class="section-title dark-text">
        {{ FrontLang::t('نكهات يمنية بطابع معروف', 'Yemeni flavors with an authentic touch') }}
    </h2>

    <p class="section-description">
        {{ FrontLang::t(
            'من المندي إلى الفحسة والسلتة، يقدّم مطعم مأرب أكلات يمنية شعبية بطابع بسيط يساعدك تصل لطلبك بسرعة بدون تعقيد.',
            'From mandi to fahsa and saltah, Marib Restaurant serves authentic Yemeni dishes in a simple and clear experience.'
        ) }}
    </p>

</div>

@endif

{{-- ==================================
    SLIDER (عروض ديناميكية من لوحة المدير)
================================== --}}
@php
    $banners = \App\Models\Banner::with('product')
        ->active()
        ->orderBy('sort_order')
        ->get();
@endphp


@if($banners->count() > 0 && in_array('offers', $homeSections))
<section style="margin-top:16px; order:{{ $homeSectionOrder['offers'] ?? 3 }};" class="dark-section">

    <div class="section-head">
        <h2 class="section-title dark-text">
            {{ FrontLang::t('عروض مميزة', 'Offers & Features') }}
        </h2>
    </div>

    <!-- السلايدر -->
    <div class="slider" id="heroSlider" data-autoplay-seconds="{{ (int) ($siteSettings?->slider_autoplay_seconds ?? 3) }}" data-direction="{{ ($siteSettings?->slider_direction ?? 'next') === 'prev' ? 'prev' : 'next' }}" data-autoplay-enabled="{{ ($siteSettings?->slider_autoplay_enabled ?? true) ? '1' : '0' }}" aria-label="{{ FrontLang::t('عروض مطعم مأرب', 'Marib Restaurant Offers') }}">
         @foreach($banners as $i => $banner)

            @php
                $bannerLink = null;

                if (($banner->link_type ?? 'none') === 'menu') {
                    $bannerLink = route('menu.index');
                } elseif (($banner->link_type ?? 'none') === 'product') {
                    if (!empty($banner->product) && !empty($banner->product->slug)) {
                        $bannerLink = route('product.show', $banner->product->slug);
                    }
                }
            @endphp

            <div class="slide {{ $i === 0 ? 'active' : '' }}">
                <img
                src="{{ $banner->image_path
                    ? asset(str_starts_with($banner->image_path, 'banners/')
                        ? 'storage/'.$banner->image_path
                        : $banner->image_path)
                    : '' }}"
                alt="{{ $banner->title }}"
                loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
            >


                <div class="slide__caption">
                    <h2 >{{ $banner->title }}</h2>

                    @if(!empty($banner->subtitle))
                        <p>{{ $banner->subtitle }}</p>
                    @endif

                    @if($bannerLink)
                        <div style="margin-top:10px;">
                            <a class="btn dark-btn" href="{{ $bannerLink }}">
                                {{ $banner->link_text ?: FrontLang::t('المزيد', 'More') }}
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        @endforeach
    </div>

    <div
        class="promo__dots"
        id="heroDots"
        style="margin-top:10px; display:flex; gap:8px; justify-content:center;"
    ></div>

</section>
@endif
<!-- سلايدر جافاسكريبت -->

<script>
/*
  سلايدر العروض — Coverflow (دوران):
  - بطاقة في المقدمة بالوسط كبيرة، والباقي خلفها على الجانبين بحجم أصغر وعمق ثلاثي الأبعاد
  - كل 3 ثوانٍ تتبادل البطاقات أماكنها بحركة دائرية سلسة (بدون اختفاء/ظهور)
  - سحب بالجوال + الضغط على بطاقة جانبية + نقاط التنقل
  - إيقاف مؤقت عند التمرير فوقه أو لمسه، ولا تشغيل تلقائي مع تقليل الحركة
*/
(function () {
  const slider = document.getElementById('heroSlider');
  if (!slider) return;

  const slides = Array.from(slider.querySelectorAll('.slide'));
  if (!slides.length) return;

  const dotsWrap = document.getElementById('heroDots');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const autoplaySeconds = parseInt(slider.dataset.autoplaySeconds || '3', 10);
  const AUTOPLAY_MS = Math.min(Math.max((isNaN(autoplaySeconds) ? 3 : autoplaySeconds) * 1000, 1000), 30000);
  const autoDirection = slider.dataset.direction === 'prev' ? -1 : 1;
  const autoplayEnabled = slider.dataset.autoplayEnabled !== '0';

  let index = 0;
  let timer = null;

  const dots = slides.map(function (_, i) {
    if (!dotsWrap) return null;
    const dot = document.createElement('button');
    dot.type = 'button';
    dot.setAttribute('aria-label', 'انتقل إلى العرض رقم ' + (i + 1));
    dot.style.cssText = 'width:10px;height:10px;border-radius:999px;border:0;cursor:pointer;opacity:.45;background:var(--primary-color);transition:opacity .3s ease, transform .3s ease;padding:0;';
    dot.addEventListener('click', function () { goTo(i); restartAutoplay(); });
    dotsWrap.appendChild(dot);
    return dot;
  });

  function circularOffset(i) {
    const n = slides.length;
    let offset = i - index;
    if (offset > n / 2) offset -= n;
    if (offset < -n / 2) offset += n;
    return offset;
  }

  function render() {
    slides.forEach(function (slide, i) {
      const offset = circularOffset(i);
      const abs = Math.abs(offset);
      let x = 0, scale = 1, rotateY = 0, translateZ = 0, opacity = 0, z = 0;

      if (abs === 0) {
        z = 30; opacity = 1;
      } else if (abs === 1) {
        x = offset * 50; scale = .78; rotateY = offset * -36; translateZ = -120; opacity = .92; z = 20;
      } else if (abs === 2) {
        x = offset * 92; scale = .6; rotateY = offset * -46; translateZ = -230; opacity = .5; z = 10;
      } else {
        x = offset * 150; scale = .55; rotateY = offset * -50; translateZ = -300; opacity = 0; z = 0;
      }

      slide.style.transform = 'translate(-50%, -50%) translateX(' + x + '%) translateZ(' + translateZ + 'px) rotateY(' + rotateY + 'deg) scale(' + scale + ')';
      slide.style.opacity = opacity;
      slide.style.zIndex = z;
      slide.style.pointerEvents = abs <= 2 ? 'auto' : 'none';
      slide.classList.toggle('active', offset === 0);
      slide.setAttribute('aria-hidden', offset === 0 ? 'false' : 'true');
    });

    dots.forEach(function (dot, i) {
      if (!dot) return;
      dot.style.opacity = i === index ? '1' : '.45';
      dot.style.transform = i === index ? 'scale(1.25)' : 'scale(1)';
    });
  }

  function next() { index = (index + 1) % slides.length; render(); }
  function prev() { index = (index - 1 + slides.length) % slides.length; render(); }
  function goTo(i) { index = ((i % slides.length) + slides.length) % slides.length; render(); }

  function startAutoplay() {
    if (reducedMotion || !autoplayEnabled || slides.length < 2) return;
    stopAutoplay();
    timer = setInterval(function () {
      index = (index + autoDirection + slides.length) % slides.length;
      render();
    }, AUTOPLAY_MS);
  }
  function stopAutoplay() {
    if (timer) { clearInterval(timer); timer = null; }
  }
  function restartAutoplay() { startAutoplay(); }

  slides.forEach(function (slide, i) {
    slide.addEventListener('click', function (event) {
      if (circularOffset(i) === 0 || event.target.closest('a')) return;
      goTo(i);
      restartAutoplay();
    });
  });

  let touchStartX = 0;
  slider.addEventListener('touchstart', function (event) {
    touchStartX = event.touches[0].clientX;
    stopAutoplay();
  }, { passive: true });

  slider.addEventListener('touchend', function (event) {
    const diff = event.changedTouches[0].clientX - touchStartX;
    if (Math.abs(diff) > 40) {
      if (diff < 0) { next(); } else { prev(); }
    }
    restartAutoplay();
  }, { passive: true });

  slider.addEventListener('mouseenter', stopAutoplay);
  slider.addEventListener('mouseleave', restartAutoplay);
  slider.addEventListener('focusin', stopAutoplay);
  slider.addEventListener('focusout', restartAutoplay);

  render();
  startAutoplay();
})();
</script>


@if(in_array('categories', $homeSections))
<div class="home-search" style="order:{{ $homeSectionOrder['categories'] ?? 4 }}">

    <form class="hero__search" action="{{ route('menu.index') }}" method="get" role="search"><input type="search" name="q" placeholder="{{ FrontLang::t('ابحث عن طبق', 'Search for a dish') }}" aria-label="{{ FrontLang::t('ابحث عن طبق', 'Search for a dish') }}"><button type="submit">{{ FrontLang::t('بحث', 'Search') }}</button></form>

</div>
{{-- شريط التصنيفات: دوائر كالمنيو داخل شريط زجاجي ثابت يظهر ما خلفه عند السحب --}}
<div class="home-cats-wrap" style="order:{{ $homeSectionOrder['categories'] ?? 4 }}">
    <div class="home-cats">
        <a class="menu-cat {{ ($catSlug === 'favorites') ? 'is-active' : '' }}" href="{{ route('home', ['cat' => 'favorites']) }}#home-products"><span class="menu-cat__img fav-cat__heart">♥</span><span class="menu-cat__name">{{ FrontLang::t('المفضلة', 'Favorites') }}</span></a>@foreach($categories as $cat)
            <a
                class="menu-cat {{ ($catSlug === $cat->slug) ? 'is-active' : '' }}" @if($catSlug === $cat->slug) aria-current="true" @endif
                href="{{ route('home', ['cat' => $cat->slug]) }}#home-products"
            >
                <span class="menu-cat__img">
                    @if(!empty($cat->cover_image))
                        <img src="{{ asset($cat->cover_image) }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'><rect width=\'100%25\' height=\'100%25\' fill=\'%23e5dbe5\'/><text x=\'50%25\' y=\'56%25\' font-size=\'52\' text-anchor=\'middle\'>🍽️</text></svg>'">
                    @else
                        🍽️
                    @endif
                </span>
                <span class="menu-cat__name">{{ FrontLang::db($cat->name, $cat->name_en) }}</span>
            </a>
        @endforeach
    </div>
</div>

@endif

{{-- منتجات --}}
@if(in_array('products', $homeSections))
@php $selectedHomeCat = ($categories ?? collect())->firstWhere('slug', $catSlug ?? ''); $isBestHomeCat = $selectedHomeCat ? (str_contains($selectedHomeCat->slug, 'الأكثر') or str_contains($selectedHomeCat->name, 'الأكثر')) : false; $homeProductsTitle = (empty($q) == false) ? 'نتائج البحث' : (($selectedHomeCat and $isBestHomeCat == false) ? $selectedHomeCat->name : 'أشهر الأطباق'); @endphp
<div id="home-products" style="margin-top:14px;scroll-margin-top:190px; order:{{ $homeSectionOrder['products'] ?? 5 }};" class="dark-section">
    <h2 class="page-title dark-text" style="margin-bottom:6px;">
        {{ $catSlug === 'favorites' ? FrontLang::t('المفضلة', 'Favorites') : (empty($q) && (empty($catSlug) || $isBestHomeCat) ? FrontLang::t('الأكثر طلبًا', 'Most Ordered') : FrontLang::t($homeProductsTitle, 'Popular Dishes')) }}
    </h2>

    <p class="page-subtitle dark-text" style="margin-top:0;">
        @if(!empty($q))
            {{ FrontLang::t('نتائج البحث عن:', 'Search results for:') }} "{{ $q }}"
        @elseif(!empty($catSlug))
            {{ FrontLang::t('منتجات التصنيف المحدد', 'Selected category products') }}
        @else
            {{ FrontLang::t('اختيارات سريعة من المنيو.', 'Quick menu selections.') }}
        @endif
    </p>

    @if($catSlug === 'favorites')@php $favProducts = \App\Models\Product::with('category')->where('is_active', true)->orderBy('sort_order')->get(); @endphp<div class="favorites-empty" data-favorites-empty hidden><p>{{ FrontLang::t('لا توجد أصناف في مفضلتك بعد. تصفح المنيو واضغط القلب على أي صنف يعجبك.', 'No favorites yet. Browse the menu and tap the heart on any dish you like.') }}</p><a class="btn btn-primary" href="{{ route('menu.index') }}">{{ FrontLang::t('تصفح المنيو', 'Browse the menu') }}</a></div><div class="menu-products home-products-list" data-favorites-grid>@foreach($favProducts as $p)@include('front.partials.product-row', ['p' => $p])@endforeach</div>@elseif($products->count() === 0)
        <p class="page-subtitle dark-text">
            {{ FrontLang::t('لا توجد منتجات مطابقة حاليا.', 'No matching products found.') }}
        </p>
    @else
        @if(empty($q) && (empty($catSlug) || $isBestHomeCat))@php $mostOrdered = \App\Models\Product::with('category')->where('is_active', true)->where('is_most_ordered', true)->orderBy('sort_order')->take(12)->get(); if ($mostOrdered->isEmpty()) { $mostOrdered = $products; } @endphp<div class="most-ordered__head"><button type="button" class="most-ordered__toggle" data-marquee-toggle aria-pressed="false" aria-label="{{ FrontLang::t('إيقاف أو تشغيل الحركة', 'Pause or play motion') }}"><span data-marquee-icon>❚❚</span></button></div><div class="most-ordered__viewport" data-marquee><div class="most-ordered__track" data-marquee-track>@foreach($mostOrdered as $p)<div class="most-ordered__slide">@include('front.partials.product-row', ['p' => $p])</div>@endforeach</div></div><section class="home-categories" aria-labelledby="home-categories-title"><div class="home-categories-head"><h2 id="home-categories-title" class="page-title dark-text">{{ \App\Support\FrontLang::t('أقسام المنيو', 'Menu categories') }}</h2><p>{{ \App\Support\FrontLang::t('اختر قسمًا لتصفح أطباقه', 'Choose a category to browse its dishes') }}</p></div><div class="home-categories-grid">@foreach($categories as $cat)@php $catCover = $cat->cover_image ?? optional($cat->products()->where('is_active', true)->whereNotNull('image_path')->orderBy('id')->first())->image_path; $catCount = $cat->products_count ?? $cat->products()->where('is_active', true)->count(); @endphp<a class="home-category-card" href="{{ url('/menu') }}#cat-{{ $cat->slug }}">@if(!empty($catCover))<span class="home-category-media"><img src="{{ \Illuminate\Support\Str::startsWith($catCover, 'http') ? $catCover : asset($catCover) }}" alt="" loading="lazy"></span>@endif @if(empty($catCover))<span class="home-category-media home-category-fallback" aria-hidden="true">🍽️</span>@endif<span class="home-category-body"><strong>{{ \App\Support\FrontLang::t($cat->name, $cat->name_en ?: $cat->name) }}</strong><small>{{ $catCount }} {{ \App\Support\FrontLang::t('صنف', 'items') }}</small></span></a>@endforeach</div></section>@else@php $selCat = empty($q) ? \App\Models\Category::where('slug', $catSlug)->first() : null; @endphp@include('front.partials.category-products', ['products' => $products, 'mode' => $selCat->display_mode ?? 'grid'])@if(false)<div class="menu-products home-products-list">@foreach($products as $p)@include('front.partials.product-row', ['p' => $p])@endforeach</div>@endif
    @endif
</div>


@endif
    </div>

@endif<section class="home-info"><a class="home-browse-menu" href="{{ route('menu.index') }}"><span>🍽️</span> {{ FrontLang::t('تصفح المنيو', 'Browse the menu') }}</a><a class="home-info-card" href="{{ route('about') }}"><span class="home-info-icon">ⓘ</span><span><strong>{{ FrontLang::t('من نحن', 'About us') }}</strong><small>{{ FrontLang::t('مطاعم مأرب للأكلات الشعبية في حي السلام بالدمام — مندي ومظبي وفحسة وفطور يمني على مدار 24 ساعة، بخيارات استلام من الفرع أو توصيل.', 'Marib Restaurants for traditional dishes in Al Salam, Dammam — mandi, madhbi, fahsa and Yemeni breakfast, 24 hours, for pickup or delivery.') }}</small></span></a><div class="home-info-card home-contact-card"><a class="home-card-link" href="{{ route('contact') }}" aria-label="{{ FrontLang::t('اتصل بنا', 'Contact us') }}"></a><span class="home-info-icon">☎</span><span><strong>{{ FrontLang::t('اتصل بنا', 'Contact us') }}</strong><small>{{ FrontLang::t('للطلب والاستفسار اتصل بنا أو راسلنا واتساب، في خدمتكم 24 ساعة.', 'Call or WhatsApp us to order or ask — we serve you 24 hours.') }}</small><a class="home-phone" href="tel:+966558111372" dir="ltr">0558111372</a></span></div></section> @endsection

