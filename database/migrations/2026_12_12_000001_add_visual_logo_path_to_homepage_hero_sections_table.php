<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homepage_hero_sections', function (Blueprint $table) {
            $table->string('visual_logo_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('homepage_hero_sections', function (Blueprint $table) {
            $table->dropColumn('visual_logo_path');
        });
    }
};
