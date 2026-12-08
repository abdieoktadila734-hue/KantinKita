<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_favorit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('murid_id')
                ->constrained('murid')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('menu_id')
                ->constrained('menu')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['murid_id', 'menu_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_favorit');
    }
};