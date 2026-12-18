<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 120);
            $table->string('heading_line_1', 140);
            $table->string('heading_line_2', 140);
            $table->text('description');
            $table->text('full_description');
            $table->string('details_label', 100);
            $table->string('read_more_label', 100);
            $table->string('read_more_route', 64);
            $table->string('primary_button_label', 100);
            $table->string('member_button_label', 100);
            $table->string('primary_route', 64);
            $table->string('member_route', 64);
            $table->string('secondary_button_label', 100);
            $table->string('secondary_route', 64);
            $table->string('visual_label', 120);
            $table->unsignedTinyInteger('slide_interval')->default(6);
            $table->boolean('is_visible')->default(true);
            $table->boolean('show_eyebrow')->default(true);
            $table->boolean('show_description')->default(true);
            $table->boolean('show_full_description')->default(true);
            $table->boolean('show_read_more')->default(true);
            $table->boolean('show_primary_action')->default(true);
            $table->boolean('show_secondary_action')->default(true);
            $table->boolean('show_visual')->default(true);
            $table->boolean('show_site_logo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_hero_sections');
    }
};
