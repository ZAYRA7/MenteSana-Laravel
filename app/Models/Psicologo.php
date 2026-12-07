<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Psicologo extends Model
{
    protected $table = 'psicologos';

    protected $fillable = ['nombre', 'clave_trabajador'];

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(Evento::class);
    }

    public function materiales(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function getPrimerNombreAttribute(): string
    {
        return explode(' ', trim($this->nombre))[0];
    }
}
