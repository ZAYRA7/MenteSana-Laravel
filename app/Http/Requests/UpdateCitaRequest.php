<?php

namespace App\Http\Requests;

use App\Models\Cita;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alumno_id' => 'required|exists:alumnos,id',
            // Al editar se permite una fecha pasada (p. ej. para marcarla como atendida)
            'fecha'     => 'required|date',
            'hora'      => 'required|date_format:H:i',
            'estado'    => ['required', Rule::in(Cita::ESTADOS)],
            'motivo'    => 'nullable|string|max:1000',
        ];
    }
}
