<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMascotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'propietario_id'   => ['required', 'exists:propietarios,id'],
            'nombre'           => ['required', 'string', 'max:80'],
            'especie'          => ['required', 'string', 'max:50'],
            'raza'             => ['nullable', 'string', 'max:80'],
            'sexo'             => ['required', 'in:H,M'],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }
}