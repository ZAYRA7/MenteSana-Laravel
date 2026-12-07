<?php

namespace App\Http\Requests;

use App\Models\Alumno;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAlumnoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $alumno = $this->route('alumno');
        $alumnoId = $alumno instanceof Alumno ? $alumno->id : $alumno;

        return [
            'matricula'    => ['required', 'string', 'max:20', Rule::unique('alumnos', 'matricula')->ignore($alumnoId)],
            'nombre'       => 'required|string|max:255',
            'edad'         => 'required|integer|between:15,99',
            'carrera'      => 'required|string|max:150',
            'cuatrimestre' => 'required|string|max:50',
            'estado_civil' => ['required', Rule::in(Alumno::ESTADOS_CIVILES)],
            'ultimo_animo' => ['nullable', Rule::in(array_keys(Alumno::ANIMOS))],
        ];
    }
}
