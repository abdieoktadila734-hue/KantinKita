<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_bahan_baku', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bahan_baku_id')
                ->constrained('bahan_baku')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('pengelola_kantin_id')
                ->nullable()
                ->constrained('pengelola_kantin')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->enum('jenis', ['masuk', 'keluar', 'penyesuaian', 'rusak']);
            $table->decimal('jumlah', 12, 2);
            $table->decimal('stok_sebelum', 12, 2);
            $table->decimal('stok_sesudah', 12, 2);
            $table->text('keterangan')->nullable();
            $table->dateTime('tanggal')->useCurrent();
            $table->timestamps();

            $table->index(['bahan_baku_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_bahan_baku');
    }
};