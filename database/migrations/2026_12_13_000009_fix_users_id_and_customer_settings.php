<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // إصلاح مفتاح جدول العملاء: جعله توليدًا تلقائيًّا إن لم يكن كذلك (دون مساس بالبيانات)
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'id')) {
            $column = DB::selectOne(
                "SELECT EXTRA FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'id'"
            );

            if ($column && stripos((string) $column->EXTRA, 'auto_increment') === false) {
                $keyCount = DB::selectOne(
                    "SELECT COUNT(*) AS c FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'id'"
                );

                if (! $keyCount || (int) $keyCount->c === 0) {
                    DB::statement('ALTER TABLE users ADD PRIMARY KEY (id)');
                }

                DB::statement('ALTER TABLE users MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
            }
        }

        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }

        if (Schema::hasTable('site_settings')) {
            $booleans = [
                'customer_registration_enabled' => true,
                'customer_phone_required' => false,
                'require_account_for_checkout' => false,
            ];

            foreach ($booleans as $column => $default) {
                if (! Schema::hasColumn('site_settings', $column)) {
                    Schema::table('site_settings', function (Blueprint $table) use ($column, $default) {
                        $table->boolean($column)->default($default);
                    });
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }

        if (Schema::hasTable('site_settings')) {
            foreach (['customer_registration_enabled', 'customer_phone_required', 'require_account_for_checkout'] as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    Schema::table('site_settings', function (Blueprint $table) use ($column) {
                        $table->dropColumn($column);
                    });
                }
            }
        }

        // لا نتراجع عن إصلاح التوليد التلقائي للمفتاح
    }
};
