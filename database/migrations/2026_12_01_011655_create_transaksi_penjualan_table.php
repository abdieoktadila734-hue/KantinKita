<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('kantin_id')
                ->constrained('kantin')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('murid_id')
                ->nullable()
                ->constrained('murid')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->foreignId('pengelola_kantin_id')
                ->nullable()
                ->constrained('pengelola_kantin')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->dateTime('tanggal_transaksi')->useCurrent();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->enum('metode_pembayaran', ['tunai', 'saldo', 'qris'])->default('tunai');
            $table->enum('status', ['pending', 'selesai', 'dibatalkan'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['kantin_id', 'tanggal_transaksi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_penjualan');
    }
};