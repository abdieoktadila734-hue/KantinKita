<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengelola_kantin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kantin_id')
                ->constrained('kantin')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('no_telepon', 20)->nullable();
            $table->string('jabatan')->default('Staf');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengelola_kantin');
    }
};