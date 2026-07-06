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
        Schema::create('transactions', function (Blueprint $table) {

            $table->id();

            // Pemilik transaksi
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Kategori transaksi
            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            // Judul transaksi
            $table->string('title', 150);

            // Nominal
            $table->decimal('amount', 15, 2);

            // income | expense | saving
            $table->string('type', 20);

            // Tanggal transaksi
            $table->date('transaction_date');

            // Catatan
            $table->text('note')
                ->nullable();

            // Bukti transaksi
            $table->string('attachment')
                ->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Index
            |--------------------------------------------------------------------------
            */

            $table->index('type');

            $table->index('transaction_date');

            $table->index(['user_id', 'transaction_date']);

            $table->index('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};