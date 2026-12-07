<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->unsignedTinyInteger('edad')->nullable()->after('nombre');
            $table->string('estado_civil', 50)->nullable()->after('cuatrimestre');
            // El ánimo ahora lo registra el propio alumno desde su inicio
            $table->string('ultimo_animo')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropColumn(['edad', 'estado_civil']);
        });
    }
};
