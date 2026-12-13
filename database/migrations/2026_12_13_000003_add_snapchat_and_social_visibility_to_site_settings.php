<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('site_settings', 'snapchat_url')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->string('snapchat_url')->nullable();
            });
        }

        foreach (['show_facebook', 'show_instagram', 'show_x', 'show_tiktok', 'show_snapchat'] as $column) {
            if (! Schema::hasColumn('site_settings', $column)) {
                Schema::table('site_settings', function (Blueprint $table) use ($column) {
                    $table->boolean($column)->default(true);
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['snapchat_url', 'show_facebook', 'show_instagram', 'show_x', 'show_tiktok', 'show_snapchat'] as $column) {
            if (Schema::hasColumn('site_settings', $column)) {
                Schema::table('site_settings', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
