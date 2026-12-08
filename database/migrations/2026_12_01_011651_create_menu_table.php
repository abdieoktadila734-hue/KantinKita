<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kantin_id')
                ->constrained('kantin')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('kategori_menu_id')
                ->constrained('kategori_menu')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('nama_menu');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->unsignedInteger('stok')->default(0);
            $table->string('foto')->nullable();
            $table->boolean('tersedia')->default(true);
            $table->timestamps();

            $table->index(['kantin_id', 'tersedia']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};