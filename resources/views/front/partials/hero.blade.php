@php
    $heroEn = app()->getLocale() === 'en';
    $heroTitle = \App\Support\FrontLang::db($siteSettings?->hero_title, $siteSettings?->hero_title_en, 'مطاعم مأرب للأكلات الشعبية', 'Marib Restaurants for Traditional Food');
    $heroSubtitle = \App\Support\FrontLang::db($siteSettings?->hero_subtitle, $siteSettings?->hero_subtitle_en, 'مطعم يمني في الدمام حي السلام — مندي ومظبي وفحسة وفطور يمني على مدار 24 ساعة', 'A Yemeni restaurant in Al Salam, Dammam — mandi, madhbi, fahsa and Yemeni breakfast, 24 hours');
    $heroBadge = \App\Support\FrontLang::db($siteSettings?->hero_badge, $siteSettings?->hero_badge_en ?? null, 'مطعم مأرب • حي السلام • الدمام', 'Marib Restaurant • Al Salam • Dammam');
    $heroMedia = $siteSettings?->hero_media_url ?: ($siteSettings?->hero_media_path ? asset('storage/' . ltrim($siteSettings->hero_media_path, '/')) : ($siteSettings?->hero_image_path ? asset('storage/' . ltrim($siteSettings->hero_image_path, '/')) : asset('images/restaurant-hero.webp')));
    $heroType = $siteSettings?->hero_media_type ?: (preg_match('/\.(mp4|webm|mov)(\?.*)?$/i', $heroMedia) ? 'video' : 'image');
    $heroPoster = $siteSettings?->hero_poster_url ?: ($siteSettings?->hero_poster_path ? asset('storage/' . ltrim($siteSettings->hero_poster_path, '/')) : asset('images/restaurant-hero.webp'));
    $primaryLabel = $heroEn ? ($siteSettings?->hero_primary_label_en ?: 'Order now') : ($siteSettings?->hero_primary_label_ar ?: 'اطلب الآن');
    $secondaryLabel = $heroEn ? ($siteSettings?->hero_secondary_label_en ?: 'View categories') : ($siteSettings?->hero_secondary_label_ar ?: 'عرض الأصناف');
    $primaryUrl = $siteSettings?->hero_primary_url ?: route('menu.index');
    $secondaryUrl = $siteSettings?->hero_secondary_url ?: '#home-products';
@endphp
<section class="marib-hero hero--full" style="order:{{ $homeSectionOrder['hero'] ?? 1 }};display:flex !important;visibility:visible !important;opacity:1 !important">
    <div class="hero__media" aria-hidden="true">
        @if($heroType === 'video')
            <img class="hero__poster" src="{{ $heroPoster }}" alt="" loading="eager">
            <video class="hero__video" autoplay muted loop playsinline preload="metadata" poster="{{ $heroPoster }}">
                <source src="{{ $heroMedia }}">
            </video>
        @else
            <img class="hero__image" src="{{ $heroMedia }}" alt="" loading="eager" fetchpriority="high">
        @endif
    </div>
    <div class="hero__shade" aria-hidden="true"></div>
    <div class="hero__content">
        @if(filled($heroBadge))<span class="hero__badge">{{ $heroBadge }}</span>@endif
        <h1>{{ $heroTitle }}</h1>
        @if(filled($heroSubtitle))<p class="hero__subtitle">{{ $heroSubtitle }}</p>@endif
        <div class="hero__actions">
            <a class="hero__btn hero__btn--primary" href="{{ $primaryUrl }}">{{ $primaryLabel }}</a>
            <a class="hero__btn hero__btn--secondary" href="{{ $secondaryUrl }}">{{ $secondaryLabel }}</a>
        </div>
        <form class="hero__search" action="{{ route('menu.index') }}" method="get" role="search">
            <input type="search" name="q" placeholder="{{ $heroEn ? 'Search for a dish' : 'ابحث عن طبق' }}" aria-label="{{ $heroEn ? 'Search for a dish' : 'ابحث عن طبق' }}">
            <button type="submit">{{ $heroEn ? 'Search' : 'بحث' }}</button>
        </form>
    </div>
    <svg class="hero__wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        <path class="hero__wave-fill" d="M0,58 C240,96 480,14 760,42 C1040,70 1240,92 1440,44 L1440,90 L0,90 Z"></path>
        <path class="hero__wave-line" d="M0,58 C240,96 480,14 760,42 C1040,70 1240,92 1440,44" fill="none"></path>
    </svg>
</section>
<script>
(function(){var v=document.querySelector('.hero__video');if(!v)return;var mq=window.matchMedia('(prefers-reduced-motion: reduce)');function apply(){if(mq.matches){v.pause();v.removeAttribute('autoplay');v.style.display='none';}else{v.style.display='';var p=v.play();if(p&&p.catch)p.catch(function(){});}}apply();if(mq.addEventListener)mq.addEventListener('change',apply);})();
</script>
