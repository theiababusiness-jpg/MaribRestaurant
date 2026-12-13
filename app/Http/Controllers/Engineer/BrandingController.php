<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\Images\ImageProcessingService;
use App\Support\SiteSettings;
use Illuminate\Http\Request;

class BrandingController extends Controller
{
    private const EXPORT_KEYS = [
        'primary_color', 'secondary_color', 'accent_color', 'product_template',
        'hero_badge', 'hero_badge_en', 'hero_title', 'hero_title_en', 'hero_subtitle', 'hero_subtitle_en',
        'home_meta_title', 'home_meta_title_en', 'home_meta_description', 'home_meta_description_en',
        'footer_about_title', 'footer_about_title_en', 'footer_about_text', 'footer_about_text_en',
        'footer_branches_title', 'footer_branches_title_en', 'footer_contact_title', 'footer_contact_title_en',
        'footer_quick_links_title', 'footer_quick_links_title_en', 'footer_copyright_text', 'footer_copyright_text_en',
        'facebook_url', 'instagram_url', 'x_url', 'tiktok_url', 'snapchat_url',
        'show_facebook', 'show_instagram', 'show_x', 'show_tiktok', 'show_snapchat',
        'enable_online_ordering', 'show_whatsapp_button', 'enable_dark_mode', 'slider_autoplay_enabled',
        'slider_autoplay_seconds', 'slider_direction',
    ];

    private const COLOR_RULE = ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'];

    private function settings(): SiteSetting
    {
        return SiteSettings::current() ?? SiteSetting::create(SiteSetting::defaults());
    }

    public function edit()
    {
        return view('engineer.branding', ['siteConfig' => SiteSettings::current()]);
    }

    public function update(Request $request, ImageProcessingService $images)
    {
        $data = $request->validate([
            'primary_color' => self::COLOR_RULE,
            'secondary_color' => self::COLOR_RULE,
            'accent_color' => self::COLOR_RULE,
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'favicon' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $settings = $this->settings();
        $oldLogo = $settings->logo_path;
        $oldFavicon = $settings->favicon_path;

        if ($request->file('logo')) {
            $data['logo_path'] = $images->store($request->file('logo'), 'images/branding');
        }

        if ($request->file('favicon')) {
            $data['favicon_path'] = $images->store($request->file('favicon'), 'images/branding');
        }

        unset($data['logo'], $data['favicon']);
        $settings->update($data);
        SiteSettings::forget();

        if (($data['logo_path'] ?? null) && $oldLogo && $oldLogo !== $data['logo_path']) {
            $images->delete($oldLogo);
        }
        if (($data['favicon_path'] ?? null) && $oldFavicon && $oldFavicon !== $data['favicon_path']) {
            $images->delete($oldFavicon);
        }

        return back()->with('success', 'تم تحديث الهوية البصرية');
    }

    public function templateEdit()
    {
        return view('engineer.template', ['siteConfig' => SiteSettings::current()]);
    }

    public function updateTemplate(Request $request)
    {
        $data = $request->validate([
            'product_template' => ['required', 'string', 'in:glass,classic,compact,grid'],
        ]);

        $this->settings()->update($data);
        SiteSettings::forget();

        return back()->with('success', 'تم تحديث قالب عرض المنتجات');
    }

    public function homeEdit()
    {
        return view('engineer.home', ['siteConfig' => SiteSettings::current()]);
    }

    public function updateHome(Request $request, ImageProcessingService $images)
    {
        $data = $request->validate([
            'hero_badge' => ['nullable', 'string', 'max:255'],
            'hero_badge_en' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_title_en' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:2000'],
            'hero_subtitle_en' => ['nullable', 'string', 'max:2000'],
            'hero_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $settings = $this->settings();
        $oldImage = $settings->hero_image_path;

        if ($request->file('hero_image')) {
            $data['hero_image_path'] = $images->store($request->file('hero_image'), 'images/hero');
        }

        unset($data['hero_image']);
        $settings->update($data);
        SiteSettings::forget();

        if (($data['hero_image_path'] ?? null) && $oldImage && $oldImage !== $data['hero_image_path']) {
            $images->delete($oldImage);
        }

        return back()->with('success', 'تم تحديث بيانات الصفحة الرئيسية');
    }

    public function featuresEdit()
    {
        return view('engineer.features', ['siteConfig' => SiteSettings::current()]);
    }

    public function updateFeatures(Request $request)
    {
        $request->validate([
            'enable_online_ordering' => ['nullable', 'boolean'],
            'show_whatsapp_button' => ['nullable', 'boolean'],
            'enable_dark_mode' => ['nullable', 'boolean'],
            'slider_autoplay_enabled' => ['nullable', 'boolean'],
        ]);

        $data = [];
        foreach (['enable_online_ordering', 'show_whatsapp_button', 'enable_dark_mode', 'slider_autoplay_enabled'] as $key) {
            $data[$key] = $request->has($key) ? 1 : 0;
        }

        $this->settings()->update($data);
        SiteSettings::forget();

        return back()->with('success', 'تم تحديث المميزات');
    }

    public function export()
    {
        $settings = $this->settings();
        $payload = collect(self::EXPORT_KEYS)
            ->mapWithKeys(fn ($key) => [$key => $settings->{$key}])
            ->all();

        return response()->json($payload, 200, [
            'Content-Disposition' => 'attachment; filename="branding-export.json"',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:512'],
        ]);

        $decoded = json_decode(file_get_contents($request->file('file')->getRealPath()), true);

        if (! is_array($decoded)) {
            return back()->withErrors(['file' => 'الملف غير صالح.']);
        }

        $data = [];
        foreach (self::EXPORT_KEYS as $key) {
            if (! array_key_exists($key, $decoded)) {
                continue;
            }

            $value = $decoded[$key];

            if (in_array($key, ['primary_color', 'secondary_color', 'accent_color'], true)) {
                if (is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
                    $data[$key] = $value;
                }
                continue;
            }

            if ($key === 'product_template') {
                if (in_array($value, ['glass', 'classic', 'compact', 'grid'], true)) {
                    $data[$key] = $value;
                }
                continue;
            }

            if (str_starts_with($key, 'show_') || in_array($key, ['enable_online_ordering', 'enable_dark_mode', 'slider_autoplay_enabled'], true)) {
                $data[$key] = $value ? 1 : 0;
                continue;
            }

            if (is_string($value) || $value === null) {
                $data[$key] = $value === null ? null : mb_substr($value, 0, 2000);
            }
        }

        $this->settings()->update($data);
        SiteSettings::forget();

        return back()->with('success', 'تم استيراد الهوية بنجاح');
    }

    public function reset(Request $request, ImageProcessingService $images)
    {
        $settings = $this->settings();
        $defaults = SiteSetting::defaults();

        $keep = [
            'primary_color', 'secondary_color', 'accent_color', 'product_template',
            'hero_badge', 'hero_badge_en', 'hero_title', 'hero_title_en', 'hero_subtitle', 'hero_subtitle_en',
            'enable_online_ordering', 'show_whatsapp_button', 'enable_dark_mode', 'slider_autoplay_enabled',
        ];

        $data = [];
        foreach ($keep as $key) {
            $data[$key] = $defaults[$key] ?? null;
        }

        foreach (['logo_path', 'favicon_path', 'hero_image_path'] as $key) {
            if (filled($settings->{$key})) {
                $images->delete($settings->{$key});
            }
            $data[$key] = null;
        }

        $settings->update($data);
        SiteSettings::forget();

        return back()->with('success', 'تمت إعادة تعيين الهوية للقيم الافتراضية');
    }
}
