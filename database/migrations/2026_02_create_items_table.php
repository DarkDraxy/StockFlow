<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articulos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('foto')->nullable();
            $table->string('estado');
            $table->string('ubicacion')->nullable();
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('restrict');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['estado', 'activo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articulos');
    }
};
