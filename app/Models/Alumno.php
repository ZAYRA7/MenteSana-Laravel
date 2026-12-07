<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumno extends Model
{
    protected $fillable = [
        'matricula',
        'nombre',
        'edad',
        'carrera',
        'cuatrimestre',
        'estado_civil',
        'ultimo_animo',
    ];

    /** Opciones de ánimo con su emoji, se usan en el inicio del alumno y en el panel del psicólogo. */
    public const ANIMOS = [
        'Motivado'  => '😄',
        'Estable'   => '🙂',
        'Estresado' => '😣',
        'Ansioso'   => '😟',
        'Triste'    => '😢',
    ];

    /** Ánimos que el psicólogo debería atender con prioridad. */
    public const ANIMOS_ALERTA = ['Ansioso', 'Triste', 'Estresado'];

    public const ESTADOS_CIVILES = ['Soltero(a)', 'Casado(a)', 'Unión libre', 'Divorciado(a)', 'Viudo(a)'];

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    public function eventosAsistire(): BelongsToMany
    {
        return $this->belongsToMany(Evento::class, 'evento_alumno')->withTimestamps();
    }

    public function getPrimerNombreAttribute(): string
    {
        return explode(' ', trim($this->nombre))[0];
    }

    public function getEmojiAnimoAttribute(): string
    {
        return self::ANIMOS[$this->ultimo_animo] ?? '❔';
    }
}
