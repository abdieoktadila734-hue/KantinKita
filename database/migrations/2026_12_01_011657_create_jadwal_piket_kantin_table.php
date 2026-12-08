<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_piket_kantin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kantin_id')
                ->constrained('kantin')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('pengelola_kantin_id')
                ->constrained('pengelola_kantin')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->enum('status', ['terjadwal', 'hadir', 'tidak_hadir'])->default('terjadwal');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['pengelola_kantin_id', 'tanggal', 'jam_mulai'], 'jadwal_piket_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_piket_kantin');
    }
};