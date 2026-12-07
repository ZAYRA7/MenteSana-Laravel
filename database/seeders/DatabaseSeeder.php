<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\Cita;
use App\Models\Evento;
use App\Models\Material;
use App\Models\Psicologo;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba para enseñar la app.
 *  - Psicólogo: clave PSI-001
 *  - Alumno:    matrícula 20260001
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $maria = Psicologo::firstOrCreate(['clave_trabajador' => 'PSI-001'], ['nombre' => 'María Gómez Herrera']);
        $carlos = Psicologo::firstOrCreate(['clave_trabajador' => 'PSI-002'], ['nombre' => 'Carlos Mendoza Ruiz']);

        $ana = Alumno::firstOrCreate(['matricula' => '20260001'], [
            'nombre' => 'Ana López Sánchez', 'edad' => 20, 'carrera' => 'Ingeniería en Software',
            'cuatrimestre' => '4', 'estado_civil' => 'Soltero(a)', 'ultimo_animo' => 'Estresado',
        ]);
        $luis = Alumno::firstOrCreate(['matricula' => '20260002'], [
            'nombre' => 'Luis Pérez Ramírez', 'edad' => 22, 'carrera' => 'Administración',
            'cuatrimestre' => '7', 'estado_civil' => 'Unión libre', 'ultimo_animo' => 'Estable',
        ]);

        if (Cita::count() === 0) {
            Cita::create([
                'alumno_id' => $ana->id, 'psicologo_id' => $maria->id, 'paciente' => $ana->nombre,
                'psicologo' => $maria->nombre, 'fecha' => today()->addDays(2)->toDateString(), 'hora' => '10:00',
                'estado' => 'Confirmada', 'motivo' => 'Me siento muy presionada por los exámenes.',
            ]);
            Cita::create([
                'alumno_id' => $luis->id, 'psicologo_id' => $maria->id, 'paciente' => $luis->nombre,
                'psicologo' => $maria->nombre, 'fecha' => today()->addDays(3)->toDateString(), 'hora' => '12:30',
                'estado' => 'Pendiente', 'motivo' => 'Quiero platicar sobre organización del tiempo.',
            ]);
        }

        if (Evento::count() === 0) {
            Evento::create([
                'psicologo_id' => $maria->id, 'titulo' => 'Taller: manejo del estrés en exámenes',
                'fecha' => today()->addDays(5)->toDateString(), 'hora' => '13:00', 'lugar' => 'Auditorio A',
                'tipo' => 'Taller', 'descripcion' => 'Técnicas de respiración y organización para la temporada de evaluaciones.',
            ]);
            Evento::create([
                'psicologo_id' => $carlos->id, 'titulo' => 'Círculo de escucha',
                'fecha' => today()->addDays(8)->toDateString(), 'hora' => '16:00', 'lugar' => 'Sala de usos múltiples',
                'tipo' => 'Grupo de apoyo', 'descripcion' => 'Un espacio seguro para compartir cómo te sientes.',
            ]);
        }

        if (Material::count() === 0) {
            Material::create([
                'psicologo_id' => $maria->id, 'titulo' => 'Respiración 4-7-8 para calmar la ansiedad',
                'tipo' => 'Ejercicio', 'descripcion' => 'Inhala 4 segundos, sostén 7 y exhala en 8. Repite 4 veces.',
            ]);
            Material::create([
                'psicologo_id' => $maria->id, 'alumno_id' => $ana->id, 'titulo' => 'Plan de estudio semanal',
                'tipo' => 'Lectura', 'descripcion' => 'Guía para dividir tus temas en bloques cortos y tomar descansos.',
            ]);
        }
    }
}
