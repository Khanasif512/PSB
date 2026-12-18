<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_audience_sections', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 80);
            $table->string('heading', 120);
            $table->string('highlight', 80);
            $table->text('description')->nullable();
            $table->string('sector_label', 80);
            $table->string('sector_note', 255)->nullable();
            $table->json('sectors');
            $table->string('professionals_label', 80);
            $table->string('professionals_heading', 120);
            $table->json('professionals_points');
            $table->string('professionals_button_label', 80);
            $table->string('professionals_action', 64);
            $table->string('organizations_label', 80);
            $table->string('organizations_heading', 120);
            $table->json('organizations_points');
            $table->string('organizations_button_label', 80);
            $table->string('organizations_action', 64);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_audience_sections');
    }
};
