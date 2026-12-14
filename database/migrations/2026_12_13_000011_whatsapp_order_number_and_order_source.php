<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings') && ! Schema::hasColumn('site_settings', 'whatsapp_order_number')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->string('whatsapp_order_number', 30)->nullable();
            });
        }

        if (Schema::hasTable('orders') && ! Schema::hasColumn('orders', 'source')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('source', 30)->default('web');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'whatsapp_order_number')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('whatsapp_order_number');
            });
        }

        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'source')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('source');
            });
        }
    }
};
