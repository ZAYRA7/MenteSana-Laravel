<?php

namespace App\Http\Requests;

use App\Models\Alumno;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAlumnoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'matricula'    => 'required|string|max:20|unique:alumnos,matricula',
            'nombre'       => 'required|string|max:255',
            'edad'         => 'required|integer|between:15,99',
            'carrera'      => 'required|string|max:150',
            'cuatrimestre' => 'required|string|max:50',
            'estado_civil' => ['required', Rule::in(Alumno::ESTADOS_CIVILES)],
            'ultimo_animo' => ['nullable', Rule::in(array_keys(Alumno::ANIMOS))],
        ];
    }
}
