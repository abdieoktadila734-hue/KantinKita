<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rekap_stok_harian', function (Blueprint $table): void {
            $table->decimal('uang_diterima', 14, 2)->nullable()->after('total_bagian_sekolah');
            $table->decimal('selisih', 14, 2)->nullable()->after('uang_diterima');
            $table->text('catatan')->nullable()->after('selisih');
        });
    }

    public function down(): void
    {
        Schema::table('rekap_stok_harian', function (Blueprint $table): void {
            $table->dropColumn(['uang_diterima', 'selisih', 'catatan']);
        });
    }
};

