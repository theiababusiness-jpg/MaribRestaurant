<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings') && ! Schema::hasColumn('site_settings', 'ordering_mode')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->string('ordering_mode', 30)->default('full');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'ordering_mode')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('ordering_mode');
            });
        }
    }
};
