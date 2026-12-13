<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('site_settings', 'slider_autoplay_seconds')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->unsignedInteger('slider_autoplay_seconds')->default(3);
            });
        }

        if (! Schema::hasColumn('site_settings', 'slider_direction')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->string('slider_direction', 20)->default('next');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('site_settings', 'slider_autoplay_seconds')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('slider_autoplay_seconds');
            });
        }

        if (Schema::hasColumn('site_settings', 'slider_direction')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('slider_direction');
            });
        }
    }
};
