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
        Schema::create('saving_goals', function (Blueprint $table) {

            $table->id();

            // Pemilik target tabungan
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Nama target
            $table->string('title', 150);

            // Target nominal
            $table->decimal('target_amount', 15, 2);

            // Nominal yang sudah terkumpul
            $table->decimal('current_amount', 15, 2)
                ->default(0);

            // Mulai menabung
            $table->date('start_date');

            // Target selesai
            $table->date('target_date')
                ->nullable();

            // Icon Lucide
            $table->string('icon', 100)
                ->nullable();

            // Warna Card
            $table->string('color', 20)
                ->default('#10B981');

            // Catatan
            $table->text('note')
                ->nullable();

            // active | completed | cancelled
            $table->string('status', 20)
                ->default('active');

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Index
            |--------------------------------------------------------------------------
            */

            $table->index('status');

            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saving_goals');
    }
};