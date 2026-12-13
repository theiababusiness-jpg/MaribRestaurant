<?php

namespace App\Providers;

use App\Models\Branch;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $settings = SiteSettings::current();
            $view->with('siteSettings', $settings);
            $view->with(
                'footerBranches',
                Schema::hasTable('branches')
                    ? Branch::query()->active()->orderBy('sort_order')->orderBy('id')->take(3)->get()
                    : collect()
            );
            $view->with(
                'footerPages',
                Schema::hasTable('pages')
                    ? \App\Models\Page::query()->published()->showInFooter()->orderBy('sort_order')->orderBy('id')->get()
                    : collect()
            );
            $view->with(
                'currencyLabel',
                \App\Support\FrontLang::db($settings?->currency_symbol_ar, $settings?->currency_symbol_en)
                    ?: (\App\Support\FrontLang::get() === 'en' ? ($settings?->currency_code ?: 'SAR') : 'ريال')
            );
        });
    }
}
