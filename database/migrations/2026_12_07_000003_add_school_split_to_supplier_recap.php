<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemasok', function (Blueprint $table): void {
            $table->decimal('persentase_sekolah', 5, 2)->nullable()->after('jenis_pasokan');
        });

        Schema::table('rekap_stok_harian', function (Blueprint $table): void {
            $table->decimal('total_bagian_sekolah', 14, 2)->default(0)->after('total_penjualan');
        });

        Schema::table('detail_rekap_stok_harian', function (Blueprint $table): void {
            $table->foreignId('pemasok_id')->nullable()->after('menu_id')->constrained('pemasok')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_pemasok')->nullable()->after('nama_menu');
            $table->decimal('persentase_sekolah', 5, 2)->nullable()->after('harga_satuan');
        });

        Schema::create('pembayaran_pemasok_rekap', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('rekap_stok_harian_id')->constrained('rekap_stok_harian')->cascadeOnDelete();
            $table->foreignId('pemasok_id')->constrained('pemasok')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_pemasok');
            $table->decimal('total_penjualan', 14, 2)->default(0);
            $table->decimal('bagian_sekolah', 14, 2)->default(0);
            $table->decimal('bagian_pemasok', 14, 2)->default(0);
            $table->foreignId('dibayar_admin_id')->nullable()->constrained('admin')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamps();

            $table->unique(['rekap_stok_harian_id', 'pemasok_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_pemasok_rekap');

        Schema::table('detail_rekap_stok_harian', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('pemasok_id');
            $table->dropColumn(['nama_pemasok', 'persentase_sekolah']);
        });

        Schema::table('rekap_stok_harian', function (Blueprint $table): void {
            $table->dropColumn('total_bagian_sekolah');
        });

        Schema::table('pemasok', function (Blueprint $table): void {
            $table->dropColumn('persentase_sekolah');
        });
    }
};
