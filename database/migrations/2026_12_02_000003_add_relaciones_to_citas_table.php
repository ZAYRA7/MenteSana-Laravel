<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->foreignId('alumno_id')->nullable()->after('id')->constrained('alumnos')->nullOnDelete();
            $table->foreignId('psicologo_id')->nullable()->after('alumno_id')->constrained('psicologos')->nullOnDelete();
            $table->text('motivo')->nullable()->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('alumno_id');
            $table->dropConstrainedForeignId('psicologo_id');
            $table->dropColumn('motivo');
        });
    }
};
