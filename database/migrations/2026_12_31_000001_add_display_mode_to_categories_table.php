<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(): void { if (!Schema::hasColumn('categories','display_mode')) { Schema::table('categories', function (Blueprint $table) { $table->string('display_mode', 32)->default('grid'); }); } }
public function down(): void { if (Schema::hasColumn('categories','display_mode')) { Schema::table('categories', function (Blueprint $table) { $table->dropColumn('display_mode'); }); } }
};
