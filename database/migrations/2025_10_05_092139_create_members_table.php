<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {

            $table->id();
            $table->string('name');
            $table->string('bim_id')->nullable();
            $table->string('member_code')->nullable();
            $table->string('organization')->nullable();
            $table->string('position')->nullable();
            $table->string('batch_group')->nullable();
            $table->string('blood_group')->nullable();
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('career_start')->nullable();
            $table->string('experience')->nullable();
            $table->string('area')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('facebook_id')->nullable();
            $table->string('linkdin_id')->nullable();
            $table->string('job_type')->nullable();
            $table->string('image')->nullable();
            $table->string('visiting_card')->nullable();
            $table->string('login_email')->unique()->nullable();
            $table->string('password');
            $table->boolean('is_active')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
