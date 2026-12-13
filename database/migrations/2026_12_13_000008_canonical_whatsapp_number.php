<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings') || ! Schema::hasColumn('site_settings', 'whatsapp_number')) {
            return;
        }

        // الرقم المعروض حاليًّا للعملاء عبر زر الواتساب يصبح هو الرقم المرجعي الموحد
        DB::table('site_settings')
            ->where(function ($query) {
                $query->whereNull('whatsapp_number')
                    ->orWhere('whatsapp_number', '')
                    ->orWhere('whatsapp_number', '966558111372');
            })
            ->update(['whatsapp_number' => '966573982778']);
    }

    public function down(): void
    {
        // لا شيء: لا نسترجع قيمة افتراضية قديمة فوق قيمة معتمدة حاليًّا
    }
};
