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
        Schema::create('monthly_budgets', function (Blueprint $table) {

            $table->id();

            // Pemilik budget
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Kategori
            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            // Bulan
            $table->unsignedTinyInteger('month');

            // Tahun
            $table->unsignedSmallInteger('year');

            // Budget
            $table->decimal('budget_amount', 15, 2);

            // Pengeluaran saat ini
            $table->decimal('spent_amount', 15, 2)
                ->default(0);

            // Persentase peringatan
            $table->unsignedTinyInteger('warning_percentage')
                ->default(80);

            // active | completed | over_budget
            $table->string('status', 20)
                ->default('active');

            $table->timestamps();

            // Satu budget per kategori per bulan
            $table->unique([
                'user_id',
                'category_id',
                'month',
                'year'
            ]);

            // Index
            $table->index([
                'user_id',
                'month',
                'year'
            ]);

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_budgets');
    }
};