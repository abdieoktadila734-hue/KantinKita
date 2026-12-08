<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kantin_id')
                ->constrained('kantin')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('pemasok_id')
                ->nullable()
                ->constrained('pemasok')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->string('nama_bahan');
            $table->string('satuan', 20); // kg, liter, pcs, dll
            $table->decimal('stok', 12, 2)->default(0);
            $table->decimal('stok_minimum', 12, 2)->default(0);
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->timestamps();

            $table->index(['kantin_id', 'nama_bahan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_baku');
    }
};