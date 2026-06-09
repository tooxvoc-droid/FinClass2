<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_transactions', function (Blueprint $table) {
            $table->dropColumn('week_number');
        });
        
        Schema::table('cash_transactions', function (Blueprint $table) {
            $table->tinyInteger('week_of_month')->nullable()->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('cash_transactions', function (Blueprint $table) {
            $table->dropColumn('week_of_month');
        });
        
        Schema::table('cash_transactions', function (Blueprint $table) {
            $table->enum('week_number', ['W1', 'W2', 'W3', 'W4', 'W5'])
                  ->nullable()
                  ->after('amount');
        });
    }
};