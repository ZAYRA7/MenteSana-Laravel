<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    protected $fillable = ['alumno_id', 'psicologo_id', 'paciente', 'fecha', 'hora', 'psicologo', 'estado', 'motivo'];

    public const ESTADOS = ['Pendiente', 'Confirmada', 'Atendida', 'Cancelada'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'alumno_id' => 'integer',
            'psicologo_id' => 'integer',
        ];
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    public function psicologoAsignado(): BelongsTo
    {
        return $this->belongsTo(Psicologo::class, 'psicologo_id');
    }

    /** Hora sin segundos, p. ej. "10:30". */
    public function getHoraCortaAttribute(): string
    {
        return substr((string) $this->hora, 0, 5);
    }

    /** Clase de color Bootstrap según el estado. */
    public function getColorEstadoAttribute(): string
    {
        return match ($this->estado) {
            'Confirmada' => 'success',
            'Pendiente'  => 'warning',
            'Cancelada'  => 'danger',
            'Atendida'   => 'primary',
            default      => 'secondary',
        };
    }
}
