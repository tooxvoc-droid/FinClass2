<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->decimal('kas_amount', 10, 2)->default(5000)->after('class_name');
            $table->enum('kas_day', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'])
                  ->default('senin')
                  ->after('kas_amount');
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn(['kas_amount', 'kas_day']);
        });
    }
};