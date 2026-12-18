<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 80);
            $table->string('heading', 120);
            $table->string('highlight', 80);
            $table->text('description');
            $table->string('form_heading', 120);
            $table->string('submit_label', 80);
            $table->string('privacy_note', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_page_contents');
    }
};
