<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Support\FrontLang;
use App\Support\SeoData;
use App\Support\SiteSettings;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $catSlug = trim((string) $request->query('cat', ''));
        $siteSettings = SiteSettings::current();

        $categories = Category::query()
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        // صورة غلاف لكل تصنيف: صورة التصنيف من لوحة التحكم إن وُجدت،
        // وإلا أول صورة منتج نشط في التصنيف.
        $categories->each(function (Category $category) {
            if (filled($category->image_path)) {
                $category->cover_image = $category->image_path;
                return;
            }

            $category->cover_image = Product::query()
                ->where('category_id', $category->id)
                ->where('is_active', 1)
                ->whereNotNull('image_path')
                ->where('image_path', '!=', '')
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->value('image_path');
        });

        // التركيز الافتراضي في الصفحة الرئيسية على قسم «الأكثر مبيعاً» إن وُجد
        // Resolve the best-selling category unconditionally: it is used below for ordering/filtering on every request. Defining it only when no ?cat= was given made every category link (e.g. ?cat=الدجاج) crash with a 500.
            $bestSellingCategory = $categories->first(function (Category $category) {
                return $category->name === 'الأكثر مبيعاً'
                    || str_contains($category->slug ?? '', 'مبيعاً')
                    || stripos($category->name_en ?? '', 'best') !== false;
            });

            if ($catSlug === '' && $q === '' && $bestSellingCategory) {
                $catSlug = $bestSellingCategory->slug;
            }

        $productsQuery = Product::query()
            ->where('is_active', 1)
            ->with(['category', 'optionGroups.options'])
            ->when($bestSellingCategory && $catSlug === $bestSellingCategory->slug, fn ($query) => $query->orderByDesc('is_most_ordered'))
            ->orderBy('sort_order')
            ->orderByDesc('id');

        if ($catSlug !== '') {
            $isBestSellingSelection = $bestSellingCategory && $catSlug === $bestSellingCategory->slug;
            $productsQuery->where(function ($query) use ($catSlug, $isBestSellingSelection) {
                $query->whereHas('category', fn ($cq) => $cq->where('slug', $catSlug));
                if ($isBestSellingSelection) { $query->orWhere('is_most_ordered', true); }
            });
        }

        if ($q !== '') {
            $productsQuery->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('name_en', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('description_en', 'like', "%{$q}%");
            });
        }

        $products = $productsQuery->take(12)->get();
        $banners = Banner::with('product')->active()->orderBy('sort_order')->get();

        $resolveImageUrl = function (?string $path): ?string {
            if (!filled($path)) {
                return null;
            }

            return asset(str_starts_with($path, 'banners/') ? 'storage/' . $path : $path);
        };

        $heroImage = $resolveImageUrl($banners->first()?->image_path) ?: asset('favicon.jpeg');

        $faqItems = [
            [
                'question' => FrontLang::t('أين يقع مطعم مأرب في الدمام؟', 'Where is Marib Restaurant located in Dammam?'),
                'answer' => FrontLang::t(
                    'يقع المطعم في حي السلام بالدمام، ويمكنك من الموقع الوصول بسرعة إلى المنيو وبيانات التواصل.',
                    'The restaurant is in Al Salam District, Dammam, and the site gives you quick access to the menu and contact details.'
                ),
            ],
            [
                'question' => FrontLang::t('ما الأكلات التي يشتهر بها مطعم مأرب؟', 'What dishes is Marib Restaurant known for?'),
                'answer' => FrontLang::t(
                    'كثير من الزوار يبدأون بالمندي أو الفحسة أو السلتة، ثم يكملون التصفح من المنيو حسب الذوق.',
                    'Many visitors start with mandi, fahsa, or saltah, then continue browsing the menu based on taste.'
                ),
            ],
            [
                'question' => FrontLang::t('هل يمكنني تصفح المنيو قبل الطلب؟', 'Can I browse the menu before ordering?'),
                'answer' => FrontLang::t(
                    'نعم، المنيو مرتب بشكل واضح لتنتقل من القسم إلى الطبق ثم إلى التفاصيل بسهولة.',
                    'Yes. The menu is organized clearly so you can move from category to dish to details with ease.'
                ),
            ],
        ];

        $seo = SeoData::make([
            'title' => FrontLang::t(
                'مطاعم مأرب للأكلات الشعبية | مطعم يمني في الدمام حي السلام',
                'Marib Restaurant | Yemeni Restaurant in Dammam Al Salam'
            ),
            'description' => FrontLang::t(
                'مطعم مأرب في الدمام حي السلام يقدم أكلات يمنية شعبية مثل المندي والفحسة والسلتة مع منيو واضح وخيارات طلب سهلة.',
                'Marib Restaurant in Dammam Al Salam serves Yemeni dishes like mandi, fahsa, and saltah with a clear menu and easy ordering.'
            ),
            'image' => $heroImage,
        ]);

        $structuredData = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Restaurant',
                'name' => FrontLang::db($siteSettings?->site_name, $siteSettings?->site_name_en) ?: FrontLang::t('مطعم مأرب', 'Marib Restaurant'),
                'url' => route('home'),
                'telephone' => $siteSettings?->support_phone,
                'image' => $seo['image'],
                'servesCuisine' => ['Yemeni', 'Middle Eastern'],
                'hasMenu' => route('menu.index'),
                'areaServed' => [
                    '@type' => 'City',
                    'name' => FrontLang::db($siteSettings?->city_name, $siteSettings?->city_name_en) ?: FrontLang::t('الدمام', 'Dammam'),
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => FrontLang::db($siteSettings?->primary_address, $siteSettings?->primary_address_en),
                    'addressLocality' => FrontLang::db($siteSettings?->city_name, $siteSettings?->city_name_en) ?: 'Dammam',
                    'addressRegion' => FrontLang::db($siteSettings?->region_name, $siteSettings?->region_name_en) ?: FrontLang::t('المنطقة الشرقية', 'Eastern Province'),
                    'addressCountry' => $siteSettings?->country_code ?: 'SA',
                ],
                'sameAs' => array_values(array_filter([
                    $siteSettings?->instagram_url,
                    $siteSettings?->facebook_url,
                    $siteSettings?->x_url,
                    $siteSettings?->tiktok_url,
                ])),
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => FrontLang::db($siteSettings?->site_name, $siteSettings?->site_name_en) ?: FrontLang::t('مطعم مأرب', 'Marib Restaurant'),
                'url' => route('home'),
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => route('menu.index') . '?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(static function (array $item) {
                    return [
                        '@type' => 'Question',
                        'name' => $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $item['answer'],
                        ],
                    ];
                }, $faqItems),
            ],
        ];

        $homeSections = $this->homeSections($siteSettings);
        $homeSectionOrder = array_flip($homeSections);

        return view('front.home', compact(
            'categories',
            'products',
            'banners',
            'faqItems',
            'catSlug',
            'q',
            'seo',
            'structuredData',
            'homeSections',
            'homeSectionOrder'
        ));
    }

    private function homeSections($siteSettings): array
    {
        $known = ['hero', 'intro', 'offers', 'categories', 'products'];
        $decoded = json_decode((string) ($siteSettings?->home_sections ?? ''), true);

        if (! is_array($decoded)) {
            return $known;
        }

        $sections = array_values(array_filter($decoded, fn ($key) => in_array($key, $known, true)));

        return array_values(array_unique(array_merge(['hero'], $sections !== [] ? $sections : $known)));
    }
}
