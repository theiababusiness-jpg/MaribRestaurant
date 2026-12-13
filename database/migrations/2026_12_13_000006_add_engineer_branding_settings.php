<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            $strings = [
                'primary_color', 'secondary_color', 'accent_color',
                'logo_path', 'favicon_path', 'hero_image_path',
                'hero_badge', 'hero_badge_en', 'hero_title', 'hero_title_en',
            ];

            foreach ($strings as $column) {
                if (! Schema::hasColumn('site_settings', $column)) {
                    Schema::table('site_settings', function (Blueprint $table) use ($column) {
                        $table->string($column)->nullable();
                    });
                }
            }

            foreach (['hero_subtitle', 'hero_subtitle_en'] as $column) {
                if (! Schema::hasColumn('site_settings', $column)) {
                    Schema::table('site_settings', function (Blueprint $table) use ($column) {
                        $table->text($column)->nullable();
                    });
                }
            }

            if (! Schema::hasColumn('site_settings', 'product_template')) {
                Schema::table('site_settings', function (Blueprint $table) {
                    $table->string('product_template', 30)->default('glass');
                });
            }

            foreach (['enable_online_ordering', 'show_whatsapp_button', 'enable_dark_mode', 'slider_autoplay_enabled'] as $column) {
                if (! Schema::hasColumn('site_settings', $column)) {
                    Schema::table('site_settings', function (Blueprint $table) use ($column) {
                        $table->boolean($column)->default(true);
                    });
                }
            }
        }

        if (Schema::hasTable('admin_users') && ! Schema::hasColumn('admin_users', 'is_engineer')) {
            Schema::table('admin_users', function (Blueprint $table) {
                $table->boolean('is_engineer')->default(false);
            });
        }
    }

    public function down(): void
    {
        $columns = [
            'primary_color', 'secondary_color', 'accent_color',
            'logo_path', 'favicon_path', 'hero_image_path',
            'hero_badge', 'hero_badge_en', 'hero_title', 'hero_title_en',
            'hero_subtitle', 'hero_subtitle_en', 'product_template',
            'enable_online_ordering', 'show_whatsapp_button', 'enable_dark_mode', 'slider_autoplay_enabled',
        ];

        if (Schema::hasTable('site_settings')) {
            foreach ($columns as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    Schema::table('site_settings', function (Blueprint $table) use ($column) {
                        $table->dropColumn($column);
                    });
                }
            }
        }

        if (Schema::hasTable('admin_users') && Schema::hasColumn('admin_users', 'is_engineer')) {
            Schema::table('admin_users', function (Blueprint $table) {
                $table->dropColumn('is_engineer');
            });
        }
    }
};
