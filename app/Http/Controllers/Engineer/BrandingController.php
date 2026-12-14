<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\Images\ImageProcessingService;
use App\Support\ContactInfo;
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
        'currency_code', 'currency_symbol_ar', 'currency_symbol_en',
        'city_name', 'city_name_en', 'region_name', 'region_name_en', 'country_code',
        'font_family', 'border_radius_preset', 'shadow_preset',
        'dark_background_color', 'dark_surface_color',
        'header_style', 'footer_style', 'home_sections',
        'enable_coupons', 'enable_customer_accounts',
        'payment_cash_enabled', 'payment_moyasar_enabled', 'payment_myfatoorah_enabled',
        'payment_cash_label', 'payment_cash_label_en',
        'payment_moyasar_label', 'payment_moyasar_label_en',
        'payment_myfatoorah_label', 'payment_myfatoorah_label_en',
        'customer_registration_enabled', 'customer_phone_required', 'require_account_for_checkout',
        'ordering_mode',
        'whatsapp_number', 'whatsapp_order_number',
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
            'dark_background_color' => self::COLOR_RULE,
            'dark_surface_color' => self::COLOR_RULE,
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
            'font_family' => ['nullable', 'string', 'in:system,cairo,tajawal,plex,rubik'],
            'border_radius_preset' => ['nullable', 'string', 'in:soft,classic,sharp,round'],
            'shadow_preset' => ['nullable', 'string', 'in:soft,strong,flat'],
            'header_style' => ['nullable', 'string', 'in:classic,glass,transparent,minimal'],
            'footer_style' => ['nullable', 'string', 'in:columns,compact,minimal'],
        ]);

        $this->settings()->update($data);
        SiteSettings::forget();

        return back()->with('success', 'تم تحديث قالب عرض المنتجات');
    }

    public function homeEdit()
    {
        $settings = SiteSettings::current();
        $known = ['hero', 'intro', 'offers', 'categories', 'products'];
        $decoded = json_decode((string) ($settings?->home_sections ?? ''), true);
        $visible = is_array($decoded) ? $decoded : $known;

        $sectionStates = [];
        foreach ($known as $index => $key) {
            $position = array_search($key, $visible, true);
            $sectionStates[$key] = [
                'enabled' => $position !== false,
                'order' => $position !== false ? $position + 1 : $index + 1,
            ];
        }

        return view('engineer.home', [
            'siteConfig' => $settings,
            'sectionStates' => $sectionStates,
        ]);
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
            'sections' => ['nullable', 'array'],
            'sections.*.enabled' => ['nullable', 'boolean'],
            'sections.*.order' => ['nullable', 'integer', 'min:0', 'max:50'],
        ]);

        $settings = $this->settings();
        $oldImage = $settings->hero_image_path;

        if ($request->file('hero_image')) {
            $data['hero_image_path'] = $images->store($request->file('hero_image'), 'images/hero');
        }

        unset($data['hero_image']);

        $knownSections = ['hero', 'intro', 'offers', 'categories', 'products'];
        $submittedSections = $data['sections'] ?? [];
        unset($data['sections']);

        $visible = collect($knownSections)
            ->filter(fn ($key) => !empty($submittedSections[$key]['enabled']))
            ->sortBy(fn ($key) => (int) ($submittedSections[$key]['order'] ?? 99))
            ->values()
            ->all();

        $data['home_sections'] = json_encode($visible !== [] ? $visible : $knownSections);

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
        $data = $request->validate([
            'ordering_mode' => ['nullable', 'string', 'in:full,whatsapp_only'],
            'whatsapp_number' => ['nullable', 'string', 'regex:/^\+?[0-9\s\-()]{9,25}$/', 'max:30'],
            'whatsapp_order_number' => ['nullable', 'string', 'regex:/^\+?[0-9\s\-()]{9,25}$/', 'max:30'],
            'enable_online_ordering' => ['nullable', 'boolean'],
            'show_whatsapp_button' => ['nullable', 'boolean'],
            'enable_dark_mode' => ['nullable', 'boolean'],
            'slider_autoplay_enabled' => ['nullable', 'boolean'],
            'enable_coupons' => ['nullable', 'boolean'],
            'enable_customer_accounts' => ['nullable', 'boolean'],
            'customer_registration_enabled' => ['nullable', 'boolean'],
            'customer_phone_required' => ['nullable', 'boolean'],
            'require_account_for_checkout' => ['nullable', 'boolean'],
            'payment_cash_enabled' => ['nullable', 'boolean'],
            'payment_moyasar_enabled' => ['nullable', 'boolean'],
            'payment_myfatoorah_enabled' => ['nullable', 'boolean'],
            'payment_cash_label' => ['nullable', 'string', 'max:100'],
            'payment_cash_label_en' => ['nullable', 'string', 'max:100'],
            'payment_moyasar_label' => ['nullable', 'string', 'max:100'],
            'payment_moyasar_label_en' => ['nullable', 'string', 'max:100'],
            'payment_myfatoorah_label' => ['nullable', 'string', 'max:100'],
            'payment_myfatoorah_label_en' => ['nullable', 'string', 'max:100'],
        ]);

        foreach (['enable_online_ordering', 'show_whatsapp_button', 'enable_dark_mode', 'slider_autoplay_enabled', 'enable_coupons', 'enable_customer_accounts', 'customer_registration_enabled', 'customer_phone_required', 'require_account_for_checkout', 'payment_cash_enabled', 'payment_moyasar_enabled', 'payment_myfatoorah_enabled'] as $key) {
            $data[$key] = $request->has($key) ? 1 : 0;
        }

        if (array_key_exists('whatsapp_number', $data)) {
            $data['whatsapp_number'] = ContactInfo::normalizeWhatsapp($data['whatsapp_number']);
        }

        if (array_key_exists('whatsapp_order_number', $data)) {
            $data['whatsapp_order_number'] = ContactInfo::normalizeWhatsapp($data['whatsapp_order_number']);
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

            if ($key === 'ordering_mode') {
                if (in_array($value, ['full', 'whatsapp_only'], true)) {
                    $data[$key] = $value;
                }
                continue;
            }

            if (in_array($key, ['whatsapp_number', 'whatsapp_order_number'], true)) {
                if (is_string($value) && preg_match('/^\+?[0-9\s\-()]{9,30}$/', $value)) {
                    $data[$key] = ContactInfo::normalizeWhatsapp($value);
                }
                continue;
            }

            if ($key === 'product_template') {
                if (in_array($value, ['glass', 'classic', 'compact', 'grid'], true)) {
                    $data[$key] = $value;
                }
                continue;
            }

            if (str_starts_with($key, 'show_') || in_array($key, ['enable_online_ordering', 'enable_dark_mode', 'slider_autoplay_enabled', 'enable_coupons', 'enable_customer_accounts', 'customer_registration_enabled', 'customer_phone_required', 'require_account_for_checkout', 'payment_cash_enabled', 'payment_moyasar_enabled', 'payment_myfatoorah_enabled'], true)) {
                $data[$key] = $value ? 1 : 0;
                continue;
            }

            $enumRules = [
                'font_family' => ['system', 'cairo', 'tajawal', 'plex', 'rubik'],
                'border_radius_preset' => ['soft', 'classic', 'sharp', 'round'],
                'shadow_preset' => ['soft', 'strong', 'flat'],
                'header_style' => ['classic', 'glass', 'transparent', 'minimal'],
                'footer_style' => ['columns', 'compact', 'minimal'],
            ];

            if (isset($enumRules[$key])) {
                if (in_array($value, $enumRules[$key], true)) {
                    $data[$key] = $value;
                }
                continue;
            }

            if ($key === 'currency_code' && is_string($value) && preg_match('/^[A-Z]{3}$/', strtoupper($value))) {
                $data[$key] = strtoupper($value);
                continue;
            }

            if ($key === 'country_code' && is_string($value) && preg_match('/^[A-Z]{2}$/', strtoupper($value))) {
                $data[$key] = strtoupper($value);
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
