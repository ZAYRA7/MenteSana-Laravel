<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Evento extends Model
{
    protected $fillable = ['psicologo_id', 'alumno_id', 'titulo', 'fecha', 'hora', 'lugar', 'descripcion', 'tipo'];

    public const TIPOS = ['Taller', 'Plática', 'Grupo de apoyo', 'Actividad recreativa', 'Conferencia'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'alumno_id' => 'integer',
            'psicologo_id' => 'integer',
        ];
    }

    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(Psicologo::class);
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    public function asistentes(): BelongsToMany
    {
        return $this->belongsToMany(Alumno::class, 'evento_alumno')->withTimestamps();
    }

    /** Eventos que puede ver un alumno: los generales y los asignados a él. */
    public function scopeParaAlumno(Builder $query, int $alumnoId): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('alumno_id')->orWhere('alumno_id', $alumnoId));
    }

    public function getHoraCortaAttribute(): string
    {
        return substr((string) $this->hora, 0, 5);
    }
}
