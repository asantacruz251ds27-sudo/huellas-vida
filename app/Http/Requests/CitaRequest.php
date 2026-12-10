<?php

namespace App\Http\Requests;

use App\Models\Cita;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('fecha') && $this->filled('hora')) {
            $this->merge([
                'fecha_hora' => $this->input('fecha') . ' ' . $this->input('hora'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'mascota_id'     => ['required', 'exists:mascotas,id'],
            'veterinario_id' => ['required',
                Rule::exists('veterinarios', 'id')->where('activo', true)],
            'fecha'          => ['required', 'date_format:Y-m-d'],
            'hora'           => ['required', Rule::in(Cita::turnos())],
            'fecha_hora'     => ['sometimes', 'date', 'after:now'],
            'motivo'         => ['required', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'mascota_id.required'     => 'Selecciona una mascota.',
            'mascota_id.exists'       => 'La mascota seleccionada no existe.',
            'veterinario_id.required' => 'Selecciona un veterinario.',
            'veterinario_id.exists'   => 'El veterinario no existe o está inactivo y no puede recibir citas.',
            'fecha.required'          => 'Elige la fecha de la cita.',
            'fecha.date_format'       => 'La fecha no tiene un formato válido.',
            'hora.required'           => 'Elige la hora de la cita.',
            'hora.in'                 => 'Selecciona una hora de la lista (08:00 a 11:30, cada 30 minutos).',
            'fecha_hora.date'         => 'La fecha y hora no son válidas.',
            'fecha_hora.after'        => 'La cita debe programarse en una fecha y hora futura.',
            'motivo.required'         => 'Escribe el motivo de la consulta.',
            'motivo.max'              => 'El motivo no puede pasar de 200 caracteres.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $inicio = Carbon::parse($this->input('fecha_hora'));
            $fin    = $inicio->copy()->addMinutes(Cita::DURACION_MINUTOS);
            $actual = $this->route('cita');

            $hayCruce = fn (string $campo, $valor) => Cita::query()
                ->where($campo, $valor)
                ->queSeCruzan($inicio, $fin)
                ->when($actual, fn ($q) => $q->whereKeyNot($actual->getKey()))
                ->exists();

            if ($hayCruce('veterinario_id', $this->input('veterinario_id'))) {
                $validator->errors()->add('veterinario_id',
                    'El veterinario ya tiene una cita que se cruza con ese horario.');
            }

            if ($hayCruce('mascota_id', $this->input('mascota_id'))) {
                $validator->errors()->add('mascota_id',
                    'La mascota ya tiene una cita que se cruza con ese horario.');
            }
        });
    }
}