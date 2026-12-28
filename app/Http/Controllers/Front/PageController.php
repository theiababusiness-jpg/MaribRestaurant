<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\FrontLang;
use App\Support\SeoData;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function about()
    {
        $cmsPage = Page::query()->published()->where('slug', 'about')->first();

        if ($cmsPage) {
            return $this->show($cmsPage);
        }

        $seo = SeoData::make([
            'title' => FrontLang::t('من نحن | مطاعم مأرب للأكلات الشعبية', 'About Us | Marib Restaurant'),
            'description' => FrontLang::t(
                'تعرف على قصة مطاعم مأرب للأكلات الشعبية ورؤيتنا ورسالتنا في تقديم الأكلات الشعبية الأصيلة في السعودية.',
                'Learn about the story, vision, and mission of Marib Restaurant in serving authentic Yemeni cuisine in Saudi Arabia.'
            ),
        ]);

        $structuredData = [[
            '@context' => 'https://schema.org',
            '@type' => 'Restaurant',
            'name' => FrontLang::t('مطاعم مأرب للأكلات الشعبية', 'Marib Restaurant'),
            'url' => route('about'),
        ]];

        return view('front.about', compact('seo', 'structuredData'));
    }

    public function show(Page $page)
    {
        abort_unless($page->is_published, 404);

        $title = FrontLang::db($page->meta_title_ar, $page->meta_title_en)
            ?: FrontLang::db($page->title_ar, $page->title_en);

        $content = FrontLang::get() === 'en'
            ? ($page->content_en ?: $page->content_ar)
            : ($page->content_ar ?: $page->content_en);

        $description = FrontLang::db($page->meta_description_ar, $page->meta_description_en)
            ?: Str::limit(strip_tags((string) $content), 160);

        $seo = SeoData::make([
            'title' => $title,
            'description' => $description,
            'type' => 'article',
        ]);

        return view('front.page', compact('page', 'seo'));
    }
}
