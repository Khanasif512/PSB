<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_bangladesh_features', function (Blueprint $table) {
            $table->id();
            $table->string('heading_line_1', 120);
            $table->string('heading_line_2', 120);
            $table->string('image_path')->nullable();
            $table->string('image_alt', 255)->nullable();
            $table->string('image_position', 32)->default('center 42%');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_bangladesh_features');
    }
};
