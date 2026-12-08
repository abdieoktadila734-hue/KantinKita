<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman_kantin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')
                ->constrained('admin')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('kantin_id') // null = pengumuman untuk semua kantin
                ->nullable()
                ->constrained('kantin')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('judul');
            $table->text('isi');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_berakhir')->nullable();
            $table->enum('status', ['draft', 'terbit', 'arsip'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman_kantin');
    }
};