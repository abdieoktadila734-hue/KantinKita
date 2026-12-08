<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_stok_harian', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('kantin_id')->constrained('kantin')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('pengelola_kantin_id')->constrained('pengelola_kantin')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('tanggal');
            $table->string('status', 40)->default('menunggu_istirahat_pertama');
            $table->decimal('total_penjualan', 14, 2)->default(0);
            $table->timestamp('stok_awal_dicatat_pada')->nullable();
            $table->timestamp('istirahat_pertama_dicatat_pada')->nullable();
            $table->timestamp('istirahat_kedua_dicatat_pada')->nullable();
            $table->foreignId('diterima_admin_id')->nullable()->constrained('admin')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('diterima_admin_pada')->nullable();
            $table->timestamps();

            $table->unique(['kantin_id', 'tanggal']);
            $table->index(['tanggal', 'status']);
        });

        Schema::create('detail_rekap_stok_harian', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('rekap_stok_harian_id')->constrained('rekap_stok_harian')->cascadeOnDelete();
            $table->foreignId('menu_id')->nullable()->constrained('menu')->nullOnDelete()->cascadeOnUpdate();
            $table->string('nama_menu');
            $table->decimal('harga_satuan', 12, 2);
            $table->unsignedInteger('stok_awal');
            $table->unsignedInteger('tambahan_stok_pertama')->default(0);
            $table->unsignedInteger('stok_setelah_istirahat_pertama')->nullable();
            $table->unsignedInteger('tambahan_stok_kedua')->default(0);
            $table->unsignedInteger('stok_setelah_istirahat_kedua')->nullable();
            $table->timestamps();

            $table->unique(['rekap_stok_harian_id', 'menu_id']);
            $table->index('nama_menu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_rekap_stok_harian');
        Schema::dropIfExists('rekap_stok_harian');
    }
};
