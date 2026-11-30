<?php

namespace App\Http\Requests;

use App\Models\Veterinario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVeterinarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // los permisos por rol llegan en la Guía 05
    }

    public function rules(): array
    {
        return [
            'dni'          => ['required', 'digits:8', 'unique:veterinarios,dni'],
            'nombres'      => ['required', 'string', 'max:80'],
            'apellidos'    => ['required', 'string', 'max:80'],
            'especialidad' => ['required', Rule::in(Veterinario::ESPECIALIDADES)],
            'colegiatura'  => ['required', 'regex:/^CMVP-\d{4,6}$/', 'unique:veterinarios,colegiatura'],
            'telefono'     => ['nullable', 'digits:9', 'starts_with:9'],
            'user_id'      => [
                'nullable',
                'unique:veterinarios,user_id',
                Rule::exists('users', 'id')->where('rol', 'veterinario'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required'             => 'El campo :attribute es obligatorio.',
            'max'                  => 'El campo :attribute admite hasta :max caracteres.',
            'dni.digits'           => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'           => 'Ya existe un veterinario con este DNI.',
            'especialidad.in'      => 'Seleccione una especialidad de la lista.',
            'colegiatura.regex'    => 'La colegiatura debe tener el formato CMVP-##### (4 a 6 dígitos).',
            'colegiatura.unique'   => 'Esta colegiatura ya está registrada.',
            'telefono.digits'      => 'El celular debe tener 9 dígitos.',
            'telefono.starts_with' => 'El celular debe empezar con 9.',
            'user_id.exists'       => 'La cuenta elegida no tiene rol veterinario.',
            'user_id.unique'       => 'Esa cuenta ya está vinculada a otro veterinario.',
        ];
    }

    public function attributes(): array
    {
        return [
            'dni'         => 'DNI',
            'colegiatura' => 'N° de colegiatura',
            'telefono'    => 'celular',
            'user_id'     => 'cuenta de usuario',
        ];
    }
}