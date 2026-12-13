<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        // تعبئة نصوص الفوتر بالقيم المعروضة حاليًّا في الواجهة إن لم تُعبَّأ بعد
        $footerDefaults = [
            'footer_about_title' => 'عن مطاعم مأرب',
            'footer_about_title_en' => 'About Marib Restaurant',
            'footer_about_text' => 'مطاعم مأرب تقدم الأكلات الشعبية الأصيلة بخيارات طلب مرنة تشمل الاستلام من الفرع أو التوصيل مع أكثر من وسيلة دفع.',
            'footer_about_text_en' => 'Marib Restaurant serves authentic Yemeni dishes with flexible ordering options including branch pickup, delivery, and multiple payment methods.',
            'footer_branches_title' => 'فروعنا',
            'footer_branches_title_en' => 'Our Branches',
            'footer_contact_title' => 'معلومات التواصل',
            'footer_contact_title_en' => 'Contact Info',
            'footer_quick_links_title' => 'روابط سريعة',
            'footer_quick_links_title_en' => 'Quick Links',
            'footer_copyright_text' => 'جميع الحقوق محفوظة',
            'footer_copyright_text_en' => 'All rights reserved',
        ];

        foreach ($footerDefaults as $column => $value) {
            if (Schema::hasColumn('site_settings', $column)) {
                DB::table('site_settings')
                    ->whereNull($column)
                    ->update([$column => $value]);
            }
        }

        // تعبئة بيانات الصفحة الرئيسية الافتراضية إن كانت فارغة
        $homeDefaults = [
            'home_meta_title' => 'مطاعم مأرب | أكلات شعبية أصيلة',
            'home_meta_title_en' => 'Marib Restaurant | Authentic Yemeni Food',
            'home_meta_description' => 'اكتشف منيو مطاعم مأرب واطلب وجبتك بسهولة مع خيارات تخصيص، توصيل سريع، وعروض موسمية.',
            'home_meta_description_en' => 'Discover the Marib Restaurant menu and order easily with custom options, fast delivery, and seasonal offers.',
        ];

        foreach ($homeDefaults as $column => $value) {
            if (Schema::hasColumn('site_settings', $column)) {
                DB::table('site_settings')
                    ->whereNull($column)
                    ->orWhere($column, '')
                    ->update([$column => $value]);
            }
        }
    }

    public function down(): void
    {
        // لا شيء: التعبئة بقيم افتراضية لا تُسترجع
    }
};
