<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mascota_id'         => ['required', 'exists:mascotas,id'],
            'veterinario_id'     => ['required', 'exists:veterinarios,id'],
            'fecha_hora'         => ['required', 'date'],
            'fecha_hora_fin'     => ['required', 'date', 'after:fecha_hora'],
            'motivo'             => ['required', 'string', 'max:200'],
            'estado'             => ['required', 'in:pendiente,confirmada,atendida,cancelada'],
            'motivo_cancelacion' => ['nullable', 'string', 'max:500'],
        ];
    }
}