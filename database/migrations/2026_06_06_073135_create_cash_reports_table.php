<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('kelas')->onDelete('cascade');
            $table->string('period', 7);
            $table->decimal('total_income', 14, 2)->default(0);
            $table->decimal('total_expense', 14, 2)->default(0);
            $table->decimal('final_balance', 14, 2)->default(0);
            $table->timestamps();
            $table->unique(['class_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_reports');
    }
};