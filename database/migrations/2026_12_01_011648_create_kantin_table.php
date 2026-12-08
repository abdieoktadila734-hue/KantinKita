<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kantin', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kantin');
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->time('jam_buka')->nullable();
            $table->time('jam_tutup')->nullable();
            $table->enum('status', ['buka', 'tutup', 'renovasi'])->default('buka');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kantin');
    }
};