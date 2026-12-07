<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            // Quién lo creó y a quién va dirigido (null = para todos los alumnos)
            $table->foreignId('psicologo_id')->nullable()->after('id')->constrained('psicologos')->nullOnDelete();
            $table->foreignId('alumno_id')->nullable()->after('psicologo_id')->constrained('alumnos')->cascadeOnDelete();
        });

        // Alumnos que confirmaron que asistirán a un evento
        Schema::create('evento_alumno', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('alumno_id')->constrained('alumnos')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['evento_id', 'alumno_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evento_alumno');

        Schema::table('eventos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('psicologo_id');
            $table->dropConstrainedForeignId('alumno_id');
        });
    }
};
