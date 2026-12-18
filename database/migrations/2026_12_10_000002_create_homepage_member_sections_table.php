<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_member_sections', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 80)->default('Our members');
            $table->string('heading', 120)->default('People who move us');
            $table->string('highlight', 80)->default('forward');
            $table->text('description')->nullable();
            $table->string('button_label', 80)->default('All members');
            $table->unsignedTinyInteger('display_count')->default(6);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_member_sections');
    }
};
