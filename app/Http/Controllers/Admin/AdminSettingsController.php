<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\SiteSetting;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $admins = AdminUser::orderByDesc('id')->get();
        $currentAdminId = auth('admin')->id();
        $siteConfig = SiteSettings::current();

        return view('admin.settings.index', compact('admins', 'currentAdminId', 'siteConfig'));
    }

    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:admin_users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        AdminUser::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'تم إضافة مدير جديد');
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $admin = auth('admin')->user();

        if (! $admin || ! Hash::check($data['current_password'], $admin->password)) {
            return back()->with('error', 'كلمة المرور الحالية غير صحيحة');
        }

        $admin->password = Hash::make($data['new_password']);
        $admin->save();

        return back()->with('success', 'تم تغيير كلمة المرور بنجاح');
    }

    public function destroyAdmin(AdminUser $admin)
    {
        $currentId = auth('admin')->id();

        if ($currentId && (int) $admin->id === (int) $currentId) {
            return back()->with('error', 'لا يمكن حذف حسابك الحالي');
        }

        $admin->delete();

        return back()->with('success', 'تم حذف المدير');
    }

    public function updateSite(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['nullable', 'string', 'max:255'],
            'site_name_en' => ['nullable', 'string', 'max:255'],
            'default_meta_description' => ['nullable', 'string'],
            'default_meta_description_en' => ['nullable', 'string'],
            'home_meta_title' => ['nullable', 'string', 'max:255'],
            'home_meta_title_en' => ['nullable', 'string', 'max:255'],
            'home_meta_description' => ['nullable', 'string'],
            'home_meta_description_en' => ['nullable', 'string'],
            'support_phone' => ['nullable', 'string', 'max:50'],
            'secondary_phone' => ['nullable', 'string', 'max:50'],
            'primary_address' => ['nullable', 'string', 'max:255'],
            'primary_address_en' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['nullable','string','max:255'],
            'hero_title_en' => ['nullable','string','max:255'],
            'hero_subtitle' => ['nullable','string','max:500'],
            'hero_subtitle_en' => ['nullable','string','max:500'],
            'hero_badge' => ['nullable','string','max:255'],
            'hero_badge_en' => ['nullable','string','max:255'],
            'hero_primary_label_ar' => ['nullable','string','max:120'],
            'hero_primary_label_en' => ['nullable','string','max:120'],
            'hero_primary_url' => ['nullable','string','max:2048'],
            'hero_secondary_label_ar' => ['nullable','string','max:120'],
            'hero_secondary_label_en' => ['nullable','string','max:120'],
            'hero_secondary_url' => ['nullable','string','max:2048'],
            'hero_media_url' => ['nullable','url','max:2048'],
            'hero_poster_url' => ['nullable','url','max:2048'],
            'hero_media_file' => ['nullable','file','mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov','mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime','max:51200'],
            'hero_poster_file' => ['nullable','file','image','mimes:jpg,jpeg,png,webp,gif','max:10240'],
            'hero_remove_media' => ['nullable','boolean'],
            'hero_remove_poster' => ['nullable','boolean'],
            'working_hours' => ['nullable', 'string', 'max:255'],
            'working_hours_en' => ['nullable', 'string', 'max:255'],
            'google_maps_url' => ['nullable', 'url'],
            'google_maps_embed_url' => ['nullable', 'string'],
            'facebook_url' => ['nullable', 'url'],
            'instagram_url' => ['nullable', 'url'],
            'x_url' => ['nullable', 'url'],
            'tiktok_url' => ['nullable', 'url'],
            'canonical_base_url' => ['nullable', 'url'],
            'ga_measurement_id' => ['nullable', 'string', 'max:100'],
            'search_console_verification' => ['nullable', 'string', 'max:255'],
        ]);

        $data = $this->handleHeroMedia($request, $data);
        $settings = SiteSettings::current() ?? SiteSetting::create(SiteSetting::defaults());
        $settings->update($data);
        SiteSettings::forget();

        return back()->with('success', 'تم تحديث إعدادات الموقع');
    }

    public function updateSocials(Request $request)
    {
        $data = $request->validate([
            'facebook_url' => ['nullable', 'url'],
            'instagram_url' => ['nullable', 'url'],
            'x_url' => ['nullable', 'url'],
            'tiktok_url' => ['nullable', 'url'],
            'snapchat_url' => ['nullable', 'url'],
            'show_facebook' => ['nullable', 'boolean'],
            'show_instagram' => ['nullable', 'boolean'],
            'show_x' => ['nullable', 'boolean'],
            'show_tiktok' => ['nullable', 'boolean'],
            'show_snapchat' => ['nullable', 'boolean'],
        ]);

        foreach (['show_facebook', 'show_instagram', 'show_x', 'show_tiktok', 'show_snapchat'] as $toggle) {
            $data[$toggle] = $request->has($toggle) ? 1 : 0;
        }

        $settings = SiteSettings::current() ?? SiteSetting::create(SiteSetting::defaults());
        $settings->update($data);
        SiteSettings::forget();

        return back()->with('success', 'تم تحديث وسائل التواصل');
    }

    public function updateWhatsapp(Request $request)
    {
        $data = $request->validate([
            'whatsapp_number' => ['nullable', 'string', 'regex:/^\+?[0-9\s\-()]{9,25}$/', 'max:30'],
            'whatsapp_order_number' => ['nullable', 'string', 'regex:/^\+?[0-9\s\-()]{9,25}$/', 'max:30'],
        ], [
            'whatsapp_number.regex' => 'صيغة رقم الواتساب غير صحيحة.',
            'whatsapp_order_number.regex' => 'صيغة رقم واتساب استلام الطلبات غير صحيحة.',
        ]);

        foreach (['whatsapp_number', 'whatsapp_order_number'] as $key) {
            $data[$key] = \App\Support\ContactInfo::normalizeWhatsapp($data[$key] ?? null);
        }

        $settings = SiteSettings::current() ?? SiteSetting::create(SiteSetting::defaults());
        $settings->update($data);
        SiteSettings::forget();

        return back()->with('success', 'تم تحديث أرقام الواتساب');
    }

    public function updateFooter(Request $request)
    {
        $data = $request->validate([
            'footer_about_title' => ['nullable', 'string', 'max:255'],
            'footer_about_title_en' => ['nullable', 'string', 'max:255'],
            'footer_about_text' => ['nullable', 'string', 'max:2000'],
            'footer_about_text_en' => ['nullable', 'string', 'max:2000'],
            'footer_branches_title' => ['nullable', 'string', 'max:255'],
            'footer_branches_title_en' => ['nullable', 'string', 'max:255'],
            'footer_contact_title' => ['nullable', 'string', 'max:255'],
            'footer_contact_title_en' => ['nullable', 'string', 'max:255'],
            'footer_quick_links_title' => ['nullable', 'string', 'max:255'],
            'footer_quick_links_title_en' => ['nullable', 'string', 'max:255'],
            'footer_copyright_text' => ['nullable', 'string', 'max:255'],
            'footer_copyright_text_en' => ['nullable', 'string', 'max:255'],
        ]);

        $settings = SiteSettings::current() ?? SiteSetting::create(SiteSetting::defaults());
        $settings->update($data);
        SiteSettings::forget();

        return back()->with('success', 'تم تحديث نصوص التذييل');
    }

    public function homePage()
    {
        return view('admin.settings.home', ['siteConfig' => SiteSettings::current()]);
    }

    public function socialsPage()
    {
        return view('admin.settings.socials', ['siteConfig' => SiteSettings::current()]);
    }
    private function handleHeroMedia(Request $request, array $data): array
    {
        $settings = SiteSettings::current();
        foreach (['hero_title','hero_title_en','hero_subtitle','hero_subtitle_en','hero_badge','hero_badge_en','hero_primary_label_ar','hero_primary_label_en','hero_primary_url','hero_secondary_label_ar','hero_secondary_label_en','hero_secondary_url','hero_media_url','hero_poster_url'] as $k) {
            if (array_key_exists($k, $data)) $data[$k] = filled($data[$k] ?? null) ? trim((string) $data[$k]) : null;
        }
        if ($request->boolean('hero_remove_media')) {
            if ($settings?->hero_media_path) \Illuminate\Support\Facades\Storage::disk('public')->delete($settings->hero_media_path);
            $data['hero_media_path'] = null; $data['hero_media_url'] = null; $data['hero_media_type'] = null;
        }
        if ($request->boolean('hero_remove_poster')) {
            if ($settings?->hero_poster_path) \Illuminate\Support\Facades\Storage::disk('public')->delete($settings->hero_poster_path);
            $data['hero_poster_path'] = null; $data['hero_poster_url'] = null;
        }
        if ($request->hasFile('hero_media_file')) {
            $file = $request->file('hero_media_file');
            $mime = (string) $file->getMimeType();
            if ($settings?->hero_media_path) \Illuminate\Support\Facades\Storage::disk('public')->delete($settings->hero_media_path);
            $data['hero_media_path'] = $file->store('hero', 'public');
            $data['hero_media_url'] = null;
            $data['hero_media_type'] = str_starts_with($mime, 'video/') ? 'video' : 'image';
        } elseif (!empty($data['hero_media_url'])) {
            $ext = strtolower(pathinfo(parse_url($data['hero_media_url'], PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
            $data['hero_media_type'] = in_array($ext, ['mp4','webm','mov'], true) ? 'video' : 'image';
        } elseif (array_key_exists('hero_media_url', $data) && empty($data['hero_media_url']) && empty($settings?->hero_media_path)) {
            $data['hero_media_type'] = null;
        }
        if ($request->hasFile('hero_poster_file')) {
            if ($settings?->hero_poster_path) \Illuminate\Support\Facades\Storage::disk('public')->delete($settings->hero_poster_path);
            $data['hero_poster_path'] = $request->file('hero_poster_file')->store('hero', 'public');
            $data['hero_poster_url'] = null;
        }
        unset($data['hero_media_file'], $data['hero_poster_file'], $data['hero_remove_media'], $data['hero_remove_poster']);
        return $data;
    }
}
