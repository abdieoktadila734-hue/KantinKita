<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu', function (Blueprint $table): void {
            $table->foreignId('pemasok_id')
                ->nullable()
                ->after('kategori_menu_id')
                ->constrained('pemasok')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('menu', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('pemasok_id');
        });
    }
};
