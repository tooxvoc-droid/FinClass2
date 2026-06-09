<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {   
        // Tambah kolom untuk tracking
        Schema::table('users', function (Blueprint $table) {
            $table->unique(['class_id', 'role'], 'unique_bendahara_per_class');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('unique_bendahara_per_class');
        });
    }
};