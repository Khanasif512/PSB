<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('presenter')->default('Professionals Society of Bangladesh presents');
            $table->text('description')->nullable();
            $table->text('video_url');
            $table->string('thumbnail')->nullable();
            $table->date('published_date');
            $table->date('event_date')->nullable();
            $table->string('venue')->nullable();
            $table->string('duration', 40)->nullable();
            $table->string('related_event_url')->nullable();
            $table->string('related_event_label', 100)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['is_visible', 'is_featured', 'published_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
