<?php

namespace App\Http\Requests;

use App\Models\Material;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validación para crear y editar material de apoyo. */
class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo'      => 'required|string|max:255',
            'tipo'        => ['required', Rule::in(array_keys(Material::TIPOS))],
            'descripcion' => 'nullable|string|max:2000',
            'enlace'      => 'nullable|url|max:500',
            // vacío = para todos los alumnos
            'alumno_id'   => 'nullable|exists:alumnos,id',
        ];
    }
}
