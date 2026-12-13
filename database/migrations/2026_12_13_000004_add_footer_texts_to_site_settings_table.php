<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $stringColumns = [
            'footer_about_title',
            'footer_about_title_en',
            'footer_branches_title',
            'footer_branches_title_en',
            'footer_contact_title',
            'footer_contact_title_en',
            'footer_quick_links_title',
            'footer_quick_links_title_en',
            'footer_copyright_text',
            'footer_copyright_text_en',
        ];

        foreach ($stringColumns as $column) {
            if (! Schema::hasColumn('site_settings', $column)) {
                Schema::table('site_settings', function (Blueprint $table) use ($column) {
                    $table->string($column)->nullable();
                });
            }
        }

        foreach (['footer_about_text', 'footer_about_text_en'] as $column) {
            if (! Schema::hasColumn('site_settings', $column)) {
                Schema::table('site_settings', function (Blueprint $table) use ($column) {
                    $table->text($column)->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        $columns = [
            'footer_about_title',
            'footer_about_title_en',
            'footer_about_text',
            'footer_about_text_en',
            'footer_branches_title',
            'footer_branches_title_en',
            'footer_contact_title',
            'footer_contact_title_en',
            'footer_quick_links_title',
            'footer_quick_links_title_en',
            'footer_copyright_text',
            'footer_copyright_text_en',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('site_settings', $column)) {
                Schema::table('site_settings', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
