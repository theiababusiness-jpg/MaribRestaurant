<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('site_settings', function (Blueprint $t) {
   foreach (['hero_media_path','hero_media_url','hero_poster_path','hero_poster_url','hero_primary_url','hero_secondary_url'] as $c) if (!Schema::hasColumn('site_settings',$c)) $t->text($c)->nullable();
   foreach (['hero_media_type','hero_badge_en','hero_primary_label_ar','hero_primary_label_en','hero_secondary_label_ar','hero_secondary_label_en'] as $c) if (!Schema::hasColumn('site_settings',$c)) $t->text($c)->nullable();
  });
 }
 public function down(): void {
  $cols=array_values(array_filter(['hero_media_path','hero_media_url','hero_media_type','hero_poster_path','hero_poster_url','hero_badge_en','hero_primary_label_ar','hero_primary_label_en','hero_primary_url','hero_secondary_label_ar','hero_secondary_label_en','hero_secondary_url'], fn($c)=>Schema::hasColumn('site_settings',$c)));
  if ($cols) Schema::table('site_settings', fn(Blueprint $t)=>$t->dropColumn($cols));
 }
};
