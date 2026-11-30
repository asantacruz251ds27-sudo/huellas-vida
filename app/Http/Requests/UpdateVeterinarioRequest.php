<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateVeterinarioRequest extends StoreVeterinarioRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();
        $id = $this->route('veterinario');

        $reglas['dni'] = [
            'required',
            'digits:8',
            Rule::unique('veterinarios', 'dni')->ignore($id),
        ];

        $reglas['colegiatura'] = [
            'required',
            'regex:/^CMVP-\d{4,6}$/',
            Rule::unique('veterinarios', 'colegiatura')->ignore($id),
        ];

        $reglas['user_id'] = [
            'nullable',
            Rule::unique('veterinarios', 'user_id')->ignore($id),
            Rule::exists('users', 'id')->where('rol', 'veterinario'),
        ];

        return $reglas;
    }
}