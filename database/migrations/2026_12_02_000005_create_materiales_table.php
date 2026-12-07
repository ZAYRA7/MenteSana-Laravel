<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psicologo_id')->nullable()->constrained('psicologos')->nullOnDelete();
            // null = material para todos los alumnos
            $table->foreignId('alumno_id')->nullable()->constrained('alumnos')->cascadeOnDelete();
            $table->string('titulo');
            $table->string('tipo', 50);
            $table->text('descripcion')->nullable();
            $table->string('enlace', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiales');
    }
};
