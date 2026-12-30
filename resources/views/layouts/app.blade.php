@php
    use App\Support\FrontLang;
    use App\Support\SeoData;

    $frontLang = FrontLang::get();
    $mainCssVersion = @filemtime(public_path('css/main.css')) ?: 1;
    $variablesCssVersion = @filemtime(public_path('css/variables.css')) ?: 1;
    $frontJsVersion = @filemtime(public_path('js/front.js')) ?: 1;
    $autoTranslateVersion = @filemtime(public_path('js/auto-translate.js')) ?: 1;
    $seoData = $seo ?? SeoData::make();
    $structuredDataBlocks = $structuredData ?? [];
    $siteName = FrontLang::db($siteSettings?->site_name, $siteSettings?->site_name_en) ?: FrontLang::t('مطاعم مأرب', 'Marib Restaurant');
    $contactPhones = implode(' - ', array_filter([
        $siteSettings?->support_phone,
        $siteSettings?->secondary_phone,
    ]));
    $socialDefinitions = [
        ['label' => 'Instagram', 'url' => $siteSettings?->instagram_url, 'visible' => $siteSettings?->show_instagram ?? true],
        ['label' => 'Facebook', 'url' => $siteSettings?->facebook_url, 'visible' => $siteSettings?->show_facebook ?? true],
        ['label' => 'X', 'url' => $siteSettings?->x_url, 'visible' => $siteSettings?->show_x ?? true],
        ['label' => 'TikTok', 'url' => $siteSettings?->tiktok_url, 'visible' => $siteSettings?->show_tiktok ?? true],
        ['label' => 'Snapchat', 'url' => $siteSettings?->snapchat_url, 'visible' => $siteSettings?->show_snapchat ?? true],
    ];
    $socialLinks = array_values(array_filter(
        $socialDefinitions,
        fn ($item) => filled($item['url'] ?? null) && ($item['visible'] ?? true)
    ));
@endphp
<!DOCTYPE html>
<html lang="{{ $frontLang }}" dir="{{ $frontLang === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-6YYR5FVCQY"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-6YYR5FVCQY');
    </script>

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-PVKLQBT9');</script>
    <!-- End Google Tag Manager -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php /* PersuasiveTitles */
if (app()->getLocale() === 'ar' && isset($seoData['title'])) {
    $path = trim(request()->path(), '/'); $brand = 'مطاعم مأرب للأكلات الشعبية';
    $title = $seoData['title']; $description = $seoData['description'] ?? '';
    if ($path === '') { $title = $brand . ' | مطعم يمني في الدمام مفتوح 24 ساعة'; $description = 'جوعان؟ مندي وحنيذ وفحسة وسلتة ومطبق ومعصوب في حي السلام بالدمام، مفتوحين 24 ساعة مع توصيل. تصفح المنيو واطلب طبقك اليمني الآن.'; }
    elseif ($path === 'menu') { $title = 'منيو ' . $brand . ' في الدمام | اطلب الآن'; $description = 'تصفح منيو مطاعم مأرب في الدمام: مندي ومظبي وحنيذ وفطور يمني وعريكة ومعصوب، بأسعار واضحة وطلب وتوصيل على مدار 24 ساعة.'; }
    elseif (str_starts_with($path, 'menu/')) { $cat = trim(str_replace(['في الدمام','منيو'], '', trim(explode('|', $title)[0]))); $examples = ['الأكثر مبيعاً'=>'مندي لحم وحنيذ وفحسة','الدجاج'=>'مندي دجاج ومظبي ومضغوط','الأسماك'=>'سمك مقلي ومشوي على الطريقة اليمنية','الغداء'=>'مندي وحنيذ وعقدة لحم','المشويات'=>'مشويات ومظبي على الفحم','المقبلات والسلطات'=>'سلطات ومقبلات تفتح النفس','مطبق'=>'مطبق مالح وحلو يجهز طازجًا','عصائر'=>'عصائر طازجة تكمل وجبتك','الفطور'=>'كبدة وفول وشكشوكة وفطور يمني','الخبز والتميس'=>'تميس وخبز ساخن من التنور','العريكة والمعصوب'=>'عريكة ومعصوب بالعسل والقشطة','المشروبات'=>'مشروبات باردة وساخنة مع وجبتك']; $ex = $examples[$cat] ?? 'أطباق يمنية شعبية'; $title = $cat . ' في الدمام | ' . $brand; $description = $cat . ' عند مطاعم مأرب في حي السلام بالدمام: ' . $ex . '. شوف الأسعار واطلب الآن، مفتوحين 24 ساعة مع توصيل.'; }
    elseif (str_starts_with($path, 'product/')) { $name = trim(explode('|', $title)[0]); $title = $name . ' في الدمام | ' . $brand; $d = trim(strip_tags($description)); $description = (mb_strlen($d) < 40 || preg_match('/^[A-Za-z0-9 ,.\-]+$/', $d)) ? $name . ' من مطاعم مأرب للأكلات الشعبية في حي السلام بالدمام، يجهز طازجًا عند الطلب. شوف السعر واطلب الآن، مفتوحين 24 ساعة مع توصيل.' : mb_substr($d, 0, 105) . ' — اطلبه من مطاعم مأرب في الدمام، مفتوحين 24 ساعة مع توصيل.'; }
    elseif ($path === 'about') { $title = 'من نحن | ' . $brand . ' في الدمام'; $description = 'تعرف على مطاعم مأرب للأكلات الشعبية في حي السلام شارع 18 بالدمام: مطبخ يمني أصيل، مندي وحنيذ وفحسة، وخدمة على مدار 24 ساعة.'; }
    elseif ($path === 'contact') { $title = 'تواصل واطلب | ' . $brand . ' في الدمام'; $description = 'زرنا في حي السلام شارع 18 بالدمام أو اطلب بالتوصيل في أي وقت، مفتوحين 24 ساعة. مطاعم مأرب للأكلات الشعبية بانتظار طلبك.'; }
    $seoData['title'] = $title; $seoData['description'] = $description;
}
@endphp
<title>{{ $seoData['title'] ?? $siteName }}</title>
    <meta name="description" content="{{ $seoData['description'] ?? '' }}">
    <meta name="robots" content="{{ $seoData['robots'] ?? 'index,follow' }}">
    <link rel="canonical" href="{{ $seoData['canonical'] ?? url()->current() }}">
    <link rel="icon" href="{{ $siteSettings?->favicon_path ? asset($siteSettings->favicon_path) : asset('favicon.jpeg') }}" type="{{ $siteSettings?->favicon_path ? 'image/webp' : 'image/jpeg' }}">

    @foreach(($seoData['alternates'] ?? []) as $hrefLang => $href)
        <link rel="alternate" hreflang="{{ $hrefLang }}" href="{{ $href }}">
    @endforeach

    <meta property="og:locale" content="{{ $seoData['locale'] ?? ($frontLang === 'en' ? 'en_US' : 'ar_SA') }}">
    <meta property="og:type" content="{{ $seoData['type'] ?? 'website' }}">
    <meta property="og:title" content="{{ $seoData['title'] ?? $siteName }}">
    <meta property="og:description" content="{{ $seoData['description'] ?? '' }}">
    <meta property="og:url" content="{{ $seoData['canonical'] ?? url()->current() }}">
    <meta property="og:site_name" content="{{ $seoData['site_name'] ?? $siteName }}">
    <meta property="og:image" content="{{ $seoData['image'] ?? asset('favicon.jpeg') }}">
    <meta name="twitter:card" content="{{ $seoData['twitter_card'] ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $seoData['title'] ?? $siteName }}">
    <meta name="twitter:description" content="{{ $seoData['description'] ?? '' }}">
    <meta name="twitter:image" content="{{ $seoData['image'] ?? asset('favicon.jpeg') }}">

    @if($siteSettings?->search_console_verification)
        <meta name="google-site-verification" content="{{ $siteSettings->search_console_verification }}">
    @endif

    <link rel="stylesheet" href="{{ asset('css/variables.css') }}?v={{ $variablesCssVersion }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}?v={{ $mainCssVersion }}">

    @php
        $fontFamilyKey = $siteSettings?->font_family ?? 'system';
        $fontStacks = [
            'cairo' => "'Cairo', sans-serif",
            'tajawal' => "'Tajawal', sans-serif",
            'plex' => "'IBM Plex Sans Arabic', sans-serif",
            'rubik' => "'Rubik', sans-serif",
        ];
        $fontStack = $fontStacks[$fontFamilyKey] ?? "system-ui, -apple-system, 'Segoe UI', Arial, sans-serif";
        $googleFont = match ($fontFamilyKey) {
            'cairo' => 'Cairo:wght@400;700;900',
            'tajawal' => 'Tajawal:wght@400;700;900',
            'plex' => 'IBM+Plex+Sans+Arabic:wght@400;600;700',
            'rubik' => 'Rubik:wght@400;600;800',
            default => null,
        };
        $cardRadius = match ($siteSettings?->border_radius_preset ?? 'soft') {
            'sharp' => '6px',
            'round' => '28px',
            'classic' => '12px',
            default => '18px',
        };
        $cardShadow = match ($siteSettings?->shadow_preset ?? 'soft') {
            'strong' => '0 18px 44px rgba(0,0,0,.18)',
            'flat' => 'none',
            default => '0 10px 30px rgba(0,0,0,.08)',
        };
        $headerStyle = in_array($siteSettings?->header_style ?? 'classic', ['classic', 'glass', 'transparent', 'minimal'], true)
            ? $siteSettings->header_style : 'classic';
        $footerStyle = in_array($siteSettings?->footer_style ?? 'columns', ['columns', 'compact', 'minimal'], true)
            ? $siteSettings->footer_style : 'columns';
    @endphp

    @if($googleFont)
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family={{ $googleFont }}&display=swap" rel="stylesheet">
    @endif

    <style>
        :root{
            --primary-color: {{ $siteSettings?->primary_color ?: '#7A3E78' }};
            --secondary-color: {{ $siteSettings?->secondary_color ?: '#B05800' }};
            --accent-color: {{ $siteSettings?->accent_color ?: '#C9A227' }};
            --font-sans: {{ $fontStack }};
            --card-radius: {{ $cardRadius }};
            --card-shadow: {{ $cardShadow }};
        }
        body.dark{
            --bg: {{ $siteSettings?->dark_background_color ?: '#0f0f11' }};
            --background-color: {{ $siteSettings?->dark_background_color ?: '#0f0f11' }};
            --card: {{ $siteSettings?->dark_surface_color ?: '#1c1c21' }};
        }
    </style>

    @if($siteSettings?->ga_measurement_id)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings->ga_measurement_id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $siteSettings->ga_measurement_id }}');
        </script>
    @endif

    @if(! empty($structuredDataBlocks))
        <script type="application/ld+json">
            {!! json_encode($structuredDataBlocks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
</head>
<body class="template-{{ $siteSettings?->product_template ?? 'glass' }} header-{{ $headerStyle }} footer-{{ $footerStyle }}" dir="{{ $frontLang === 'ar' ? 'rtl' : 'ltr' }}">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PVKLQBT9"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    
<header class="site-header">
    <div class="container">
        <div class="header-desktop">
            <nav class="nav">
                @if($siteSettings?->logo_path)
                    <a href="{{ route('home') }}" aria-label="{{ $siteName }}" style="display:inline-flex; align-items:center; margin-inline-end:6px;">
                        <img src="{{ asset($siteSettings->logo_path) }}" alt="{{ $siteName }}" style="height:38px; width:auto; display:block;">
                    </a>
                @endif
                <div style="margin-inline-start:10px; display:flex; gap:8px; align-items:center;">
                    @if($frontLang === 'ar')
                        <a class="nav__link" href="{{ route('front.lang', 'en') }}">EN</a>
                    @else
                        <a class="nav__link" href="{{ route('front.lang', 'ar') }}">AR</a>
                    @endif
                    @if($siteSettings?->enable_dark_mode ?? true)
                        <button class="nav__link theme-toggle" type="button" style="border: none; cursor: pointer; font-family: inherit; display: inline-flex; align-items: center; justify-content: center; padding: 8px 12px; line-height: 1;">☾</button>
                    @endif
                </div>

                <a class="nav__link" href="{{ route('home') }}">{{ FrontLang::t('الرئيسية', 'Home') }}</a>
                <a class="nav__link" href="{{ route('menu.index') }}">{{ FrontLang::t('المنيو', 'Menu') }}</a><a class="nav__link fav-link" href="{{ route('favorites') }}"><span class="fav-link__heart">♥</span> {{ FrontLang::t('المفضلة', 'Favorites') }}<span class="fav-count" data-fav-count hidden>0</span></a>
                @if(($siteSettings?->ordering_mode ?? 'full') !== 'whatsapp_only')
                    <a class="nav__link fav-link" href="{{ route('favorites') }}"><span class="fav-link__heart">♥</span> {{ FrontLang::t('المفضلة', 'Favorites') }}<span class="fav-count" data-fav-count hidden>0</span></a><a class="nav__link" href="{{ route('cart.index') }}">{{ FrontLang::t('السلة', 'Cart') }}</a>
                @endif
                @if(($siteSettings?->enable_customer_accounts) && (($siteSettings?->ordering_mode ?? 'full') !== 'whatsapp_only'))
                    <a class="nav__link" href="{{ auth()->check() ? route('customer.account') : route('customer.login') }}">{{ auth()->check() ? FrontLang::t('حسابي', 'Account') : FrontLang::t('دخول', 'Login') }}</a>
                @endif
                <a class="nav__link" href="{{ route('contact') }}">{{ FrontLang::t('تواصل معنا', 'Contact Us') }}</a>
                <a class="nav__link" href="{{ route('about') }}">{{ FrontLang::t('من نحن', 'About Us') }}</a>
            </nav>
        </div>

        <div class="header-mobile" style="justify-content: space-between;">
            <div style="display:flex; gap:8px; align-items:center;">
                @if($siteSettings?->logo_path)
                    <a href="{{ route('home') }}" aria-label="{{ $siteName }}" style="display:inline-flex; align-items:center;">
                        <img src="{{ asset($siteSettings->logo_path) }}" alt="{{ $siteName }}" style="height:36px; width:auto; display:block;">
                    </a>
                @endif
                @if($siteSettings?->enable_dark_mode ?? true)
                    <button id="themeToggle" class="theme-toggle nav__link" type="button" style="border: none; cursor: pointer; font-family: inherit; display: inline-flex; align-items: center; justify-content: center; padding: 8px 12px; line-height: 1;">☾</button>
                @endif<a class="nav__link fav-link" href="{{ route('favorites') }}" aria-label="{{ FrontLang::t('المفضلة', 'Favorites') }}"><span class="fav-link__heart">♥</span><span class="fav-count" data-fav-count hidden>0</span></a><a class="nav__link lang-toggle-mobile" href="{{ route('front.lang', $frontLang === 'ar' ? 'en' : 'ar') }}" aria-label="{{ $frontLang === 'ar' ? 'English' : 'العربية' }}">{{ $frontLang === 'ar' ? 'EN' : 'AR' }}</a>
                @if(($siteSettings?->ordering_mode ?? 'full') !== 'whatsapp_only')
                    <a class="nav__link fav-link" href="{{ route('favorites') }}" aria-label="{{ FrontLang::t('المفضلة', 'Favorites') }}"><span class="fav-link__heart">♥</span><span class="fav-count" data-fav-count hidden>0</span></a><a href="{{ route('cart.index') }}" class="nav__link cart-link" title="{{ FrontLang::t('السلة', 'Cart') }}">
                        🛒
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="cart-badge">{{ count(session('cart')) }}</span>
                        @endif
                    </a>
                @endif
            </div>
            </div></div><nav class="mobile-bottom-nav" aria-label="{{ FrontLang::t('التنقل', 'Navigation') }}"><a class="mobile-bottom-nav__item {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/></svg><span>{{ FrontLang::t('الرئيسية', 'Home') }}</span></a><a class="mobile-bottom-nav__item {{ request()->routeIs('menu.*') || request()->routeIs('product.*') ? 'is-active' : '' }}" href="{{ route('menu.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3v7"/><path d="M4.5 3v4a2.5 2.5 0 0 0 5 0V3"/><path d="M7 10v11"/><path d="M17 3c-1.8 1.6-2.6 4-2.6 6.5 0 2 .9 3.5 2.6 3.5v8"/><path d="M17 3v18"/></svg><span>{{ FrontLang::t('الأصناف', 'Categories') }}</span></a><a class="mobile-bottom-nav__item {{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><circle cx="12" cy="8" r="1" fill="currentColor" stroke="none"/></svg><span>{{ FrontLang::t('من نحن', 'About Us') }}</span></a><a class="mobile-bottom-nav__item {{ request()->routeIs('contact') ? 'is-active' : '' }}" href="{{ route('contact') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><span>{{ FrontLang::t('اتصل بنا', 'Contact Us') }}</span></a></nav>
</header>

@if(session('success'))
    <div id="flashMessage" class="flash-success">{{ session('success') }}</div>
@endif

<main class="main">
    <div class="container">
        @yield('content')
    </div>
</main>

<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-col footer-about">
            <h4>{{ FrontLang::db($siteSettings?->footer_about_title, $siteSettings?->footer_about_title_en) ?: FrontLang::t('عن مطاعم مأرب', 'About Marib Restaurant') }}</h4>
            <p>
                {{ FrontLang::db($siteSettings?->footer_about_text, $siteSettings?->footer_about_text_en) ?: FrontLang::t(
                    'مطاعم مأرب تقدم الأكلات الشعبية الأصيلة بخيارات طلب مرنة تشمل الاستلام من الفرع أو التوصيل مع أكثر من وسيلة دفع.',
                    'Marib Restaurant serves authentic Yemeni dishes with flexible ordering options including branch pickup, delivery, and multiple payment methods.'
                ) }}
            </p>
        </div>

        <div class="footer-col footer-branches">
            <h4>{{ FrontLang::db($siteSettings?->footer_branches_title, $siteSettings?->footer_branches_title_en) ?: FrontLang::t('فروعنا', 'Our Branches') }}</h4>

            @forelse($footerBranches as $branch)
                <div class="branch-box">
                    <h5>{{ FrontLang::db($branch->name, $branch->name_en) }}</h5>
                    @if($branch->address || $branch->address_en)
                        <p>{{ FrontLang::db($branch->address, $branch->address_en) }}</p>
                    @endif
                    @if($branch->phone || $branch->whatsapp_number)
                        <p class="branch-phones">{{ implode(' - ', array_filter([$branch->phone, $branch->whatsapp_number])) }}</p>
                    @endif
                </div>
            @empty
                <div class="branch-box">
                    <h5>{{ FrontLang::t('الفرع الرئيسي', 'Main Branch') }}</h5>
                    <p>{{ FrontLang::db($siteSettings?->primary_address, $siteSettings?->primary_address_en) ?: FrontLang::t('سيتم تحديث بيانات الفروع قريبًا.', 'Branch details will be updated soon.') }}</p>
                    @if($contactPhones)
                        <p class="branch-phones">{{ $contactPhones }}</p>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="footer-col">
            <h4>{{ FrontLang::db($siteSettings?->footer_contact_title, $siteSettings?->footer_contact_title_en) ?: FrontLang::t('معلومات التواصل', 'Contact Info') }}</h4>
            <ul>
                @if($contactPhones)
                    <li>{{ $contactPhones }}</li>
                @endif
                @if($siteSettings?->whatsapp_number)
                    <li>{{ FrontLang::t('واتساب', 'WhatsApp') }}: {{ $siteSettings->whatsapp_number }}</li>
                @endif
                @if($siteSettings?->working_hours || $siteSettings?->working_hours_en)
                    <li>{{ FrontLang::db($siteSettings?->working_hours, $siteSettings?->working_hours_en) }}</li>
                @endif
            </ul>
        </div>

        <div class="footer-col">
            <h4>{{ FrontLang::db($siteSettings?->footer_quick_links_title, $siteSettings?->footer_quick_links_title_en) ?: FrontLang::t('روابط سريعة', 'Quick Links') }}</h4>
            <ul>
                <li><a href="{{ route('home') }}">{{ FrontLang::t('الرئيسية', 'Home') }}</a></li>
                <li><a href="{{ route('menu.index') }}">{{ FrontLang::t('المنيو', 'Menu') }}</a></li>
                <li><a href="{{ route('about') }}">{{ FrontLang::t('من نحن', 'About Us') }}</a></li>
                <li><a href="{{ route('contact') }}">{{ FrontLang::t('تواصل معنا', 'Contact Us') }}</a></li>
                <li><a href="{{ route('sitemap') }}">Sitemap</a></li>
                @foreach($footerPages ?? [] as $footerPage)
                    <li><a href="{{ route('page.show', $footerPage) }}">{{ FrontLang::db($footerPage->title_ar, $footerPage->title_en) }}</a></li>
                @endforeach
                @if($siteSettings?->google_maps_url)
                    <li><a href="{{ $siteSettings->google_maps_url }}" target="_blank" rel="noopener">{{ FrontLang::t('الموقع على الخريطة', 'Open in Maps') }}</a></li>
                @endif
            </ul>

            @if(! empty($socialLinks))
                <div class="footer-socials">
                    @foreach($socialLinks as $social)
                        <a class="footer-social" href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}">
                            @if($social['label'] === 'Facebook')
                                <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path fill="currentColor" d="M13.5 21v-7h2.8l.4-3.4h-3.2V8.1c0-1 .3-1.6 1.7-1.6h1.7V3.4c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.4V14h2.8v7h3.3z"/></svg>
                            @elseif($social['label'] === 'Instagram')
                                <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.2" cy="6.8" r="1.4" fill="currentColor"/></svg>
                            @elseif($social['label'] === 'X')
                                <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path fill="currentColor" d="M4 3h4.6l4.1 5.9L17.6 3H21l-6.6 8.2L21.3 21h-4.6l-4.5-6.4L6.7 21H3.3l7-8.7L4 3z"/></svg>
                            @elseif($social['label'] === 'TikTok')
                                <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M15 3v13" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/><path d="M15 3c.7 2.9 3 4.9 6 5.2" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/><circle cx="11" cy="17.5" r="3.8" fill="currentColor"/></svg>
                            @elseif($social['label'] === 'Snapchat')
                                <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M12 3c3.2 0 5.8 2.6 5.8 5.9 0 1.9.5 3.2 1.4 4.4.3.4.2 1-.3 1.2-1 .5-2 .8-3 1.1.4.6.3 1.2-.2 1.7-.3.4-.9.4-1.3.1-.7-.5-1.5-.7-2.4-.7s-1.7.2-2.4.7c-.4.3-1 .3-1.3-.1-.5-.5-.6-1.1-.2-1.7-1-.3-2-.6-3-1.1-.5-.2-.6-.8-.3-1.2.9-1.2 1.4-2.5 1.4-4.4C6.2 5.6 8.8 3 12 3z"/><circle cx="9.2" cy="10.2" r="1.15" fill="currentColor"/><circle cx="14.8" cy="10.2" r="1.15" fill="currentColor"/></svg>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="footer-bottom">© {{ now()->year }} {{ FrontLang::db($siteSettings?->footer_copyright_text, $siteSettings?->footer_copyright_text_en) ?: FrontLang::t('جميع الحقوق محفوظة', 'All rights reserved') }} | {{ $siteName }}</div>
</footer>

<script>
    (function () {
        const flash = document.getElementById('flashMessage');

        if (flash) {
            setTimeout(() => {
                flash.style.opacity = '0';
                flash.style.transition = 'opacity .4s ease';
                setTimeout(() => flash.remove(), 400);
            }, 3000);
        }

        const darkEnabled = {{ ($siteSettings?->enable_dark_mode ?? true) ? 'true' : 'false' }};
        const savedTheme = localStorage.getItem('theme');
        const isDark = darkEnabled && savedTheme === 'dark';
        if (isDark) {
            document.body.classList.add('dark');
        }

        const themeToggles = document.querySelectorAll('.theme-toggle');
        // Set initial icon based on theme
        themeToggles.forEach(toggle => {
            toggle.textContent = isDark ? '☀️' : '☾';
        });

        themeToggles.forEach(toggle => {
            toggle.addEventListener('click', () => {
                document.body.classList.toggle('dark');
                const darkNow = document.body.classList.contains('dark');
                localStorage.setItem('theme', darkNow ? 'dark' : 'light');
                
                themeToggles.forEach(t => {
                    t.textContent = darkNow ? '☀️' : '☾';
                });
            });
        });
    })();

    function toggleMobileMenu() {
        const drawer = document.getElementById('mobileMenu');
        const overlay = document.getElementById('mobileOverlay');

        if (!drawer || !overlay) {
            return;
        }

        const isOpen = drawer.classList.contains('is-open');

        if (isOpen) {
            drawer.classList.remove('is-open');
            overlay.classList.remove('is-open');
            drawer.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('no-scroll');
        } else {
            drawer.classList.add('is-open');
            overlay.classList.add('is-open');
            drawer.setAttribute('aria-hidden', 'false');
            document.body.classList.add('no-scroll');
        }
    }
</script>
@if(($siteSettings?->ordering_mode ?? 'full') === 'whatsapp_only')
@php
    $waCartItems = session('cart', []);
    $waCartCount = count($waCartItems);
    $waCartTotal = collect($waCartItems)->sum(fn ($item) => (float) ($item['final_price'] ?? 0));
@endphp
<div id="waCartBar" class="wa-cart-bar" @if($waCartCount === 0) style="display:none;" @endif>
    <button type="button" id="waCartOpen" class="wa-cart-bar__btn">
        <span>{{ FrontLang::t('تأكيد الطلب', 'Confirm Order') }}</span>
        <span class="wa-cart-bar__count" id="waCartBarCount">{{ $waCartCount }}</span>
        <span class="wa-cart-bar__total" id="waCartBarTotal">{{ number_format($waCartTotal, 2) }} {{ $currencyLabel }}</span>
    </button>
</div>
<div id="waCartSheet" class="wa-cart-sheet" hidden>
    <div class="wa-cart-sheet__overlay" data-wa-close></div>
    <div class="wa-cart-sheet__panel">
        <div class="wa-cart-sheet__head">
            <strong>{{ FrontLang::t('سلة الطلبات', 'Order Cart') }} (<span id="waCartSheetCount">{{ $waCartCount }}</span>)</strong>
            <button type="button" class="wa-cart-sheet__close" data-wa-close aria-label="Close">✕</button>
        </div>
        <div id="waCartSheetBody"></div>
        <div id="waOrderSuccess" class="wa-order-success" hidden>
            ✅ {{ FrontLang::t('تم تسجيل طلبك في لوحة المطعم وإرساله.', 'Your order was registered in the restaurant panel and sent.') }}
            <span id="waOrderCodeWrap" hidden>{{ FrontLang::t('رقم الطلب', 'Order No.') }}: <strong data-order-code></strong></span>
            <br>{{ FrontLang::t('أكمل إرسال الرسالة في تبويب واتساب الذي سيفتح لك، وتم تفريغ سلتك.', 'Complete sending the message in the WhatsApp tab that will open for you. Your cart has been cleared.') }}
        </div>
        <div class="wa-cart-sheet__foot">
            <span>{{ FrontLang::t('الإجمالي الكلي', 'Grand Total') }}</span>
            <strong id="waCartSheetTotal">{{ number_format($waCartTotal, 2) }} {{ $currencyLabel }}</strong>
        </div>
        <form id="waOrderForm" method="POST" action="{{ route('cart.whatsapp-order') }}">
            @csrf
            <fieldset class="wa-order-type">
                <legend>{{ FrontLang::t('نوع الطلب', 'Order type') }}</legend>
                <div class="wa-order-type__options">
                    <label>
                        <input type="radio" name="fulfillment_method" value="delivery">
                        <span>🚚 {{ FrontLang::t('توصيل', 'Delivery') }}</span>
                    </label>
                    <label>
                        <input type="radio" name="fulfillment_method" value="pickup" checked>
                        <span>🛍️ {{ FrontLang::t('من المحل', 'Pickup') }}</span>
                    </label>
                </div>
            </fieldset>
            <button type="submit" id="waOrderSend" class="wa-cart-send">{{ FrontLang::t('إرسال الطلب عبر واتساب', 'Send Order via WhatsApp') }}</button>
        </form>
    </div>
</div>
@endif

@if(($siteSettings?->show_whatsapp_button ?? true) && (($siteSettings?->ordering_mode ?? 'full') !== 'whatsapp_only'))
<a class="wa-float" id="waFloat" href="https://wa.me/{{ \App\Support\ContactInfo::whatsappDigits() }}?text={{ urlencode('مرحبا مطعم مأرب، أرجو الاستفسار عن طلب') }}" target="_blank" rel="noopener" aria-label="{{ FrontLang::t('تواصل معنا واتساب', 'Chat on WhatsApp') }}">
    <span class="wa-float__pulse" aria-hidden="true"></span>
    <span class="wa-float__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" focusable="false">
            <path fill="#ffffff" d="M12 3.2a8.8 8.8 0 0 0-7.6 13.2L3.2 20.8l4.5-1.2A8.8 8.8 0 1 0 12 3.2z"/>
            <path fill="#25D366" transform="translate(4.6 4.6) scale(0.615)" d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
    </span>
</a>
@endif

<script src="{{ asset('js/auto-translate.js') }}?v={{ $autoTranslateVersion }}" defer></script>
<script src="{{ asset('js/front.js') }}?v={{ $frontJsVersion }}"></script>
<script src="{{ asset('js/csrf-refresh.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/csrf-refresh.js')) }}"></script>
</body>
</html>
