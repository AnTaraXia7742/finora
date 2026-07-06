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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // Pemilik kategori
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Nama kategori
            $table->string('name', 100);

            // Jenis kategori
            $table->string('type', 20);

            // Icon Lucide
            $table->string('icon')->nullable();

            // Warna kategori
            $table->string('color', 20)
                ->default('#3B82F6');

            // Deskripsi
            $table->string('description')
                ->nullable();

            // Status
            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();

            // Constraint
            $table->unique(['user_id', 'name']);

            // Index
            $table->index('type');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};