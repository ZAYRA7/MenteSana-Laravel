<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    protected $table = 'materiales';

    protected $fillable = ['psicologo_id', 'alumno_id', 'titulo', 'tipo', 'descripcion', 'enlace'];

    public const TIPOS = [
        'Lectura'   => '📖',
        'Video'     => '🎬',
        'Audio'     => '🎧',
        'Ejercicio' => '📝',
    ];

    protected function casts(): array
    {
        return [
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

    /** Material que puede ver un alumno: el general y el asignado a él. */
    public function scopeParaAlumno(Builder $query, int $alumnoId): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('alumno_id')->orWhere('alumno_id', $alumnoId));
    }

    public function getEmojiAttribute(): string
    {
        return self::TIPOS[$this->tipo] ?? '📌';
    }
}
