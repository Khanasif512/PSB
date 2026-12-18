<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homes', function (Blueprint $table) {
            $table->boolean('hero_visible')->default(true);
            $table->unsignedSmallInteger('hero_order')->default(0);
            $table->string('hero_position', 24)->default('center');
        });
    }

    public function down(): void
    {
        Schema::table('homes', function (Blueprint $table) {
            $table->dropColumn(['hero_visible', 'hero_order', 'hero_position']);
        });
    }
};
