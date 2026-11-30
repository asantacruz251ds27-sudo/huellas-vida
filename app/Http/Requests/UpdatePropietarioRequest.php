<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdatePropietarioRequest extends StorePropietarioRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();

        $reglas['dni'] = [
            'required',
            'digits:8',
            Rule::unique('propietarios', 'dni')->ignore($this->route('propietario')),
        ];

        return $reglas;
    }
}