<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setoran_pemasok', function (Blueprint $table) {
            $table->id();
            $table->string('kode_setoran', 30)->unique();
            $table->foreignId('pemasok_id')
                ->constrained('pemasok')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('kantin_id')
                ->constrained('kantin')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('bahan_baku_id')
                ->nullable()
                ->constrained('bahan_baku')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->date('tanggal_setor');
            $table->decimal('jumlah', 12, 2);
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('total_harga', 12, 2);
            $table->enum('status_pembayaran', ['belum_lunas', 'lunas'])->default('belum_lunas');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['pemasok_id', 'tanggal_setor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setoran_pemasok');
    }
};