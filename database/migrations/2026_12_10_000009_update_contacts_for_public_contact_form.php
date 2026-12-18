<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('phone')->nullable()->change();
            $table->text('message')->change();
        });
    }

    public function down(): void
    {
        DB::table('contacts')->whereNull('phone')->update(['phone' => '']);

        Schema::table('contacts', function (Blueprint $table) {
            $table->string('phone')->nullable(false)->change();
            $table->string('message', 255)->change();
        });
    }
};
