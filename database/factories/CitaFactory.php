<?php

namespace Database\Factories;

use App\Models\Mascota;
use App\Models\Veterinario;
use Illuminate\Database\Eloquent\Factories\Factory;

class CitaFactory extends Factory
{
    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('+1 day', '+10 days');

        return [
            'mascota_id'     => Mascota::factory(),
            'veterinario_id' => Veterinario::factory(),
            'fecha_hora'     => $inicio,
            'fecha_hora_fin' => (clone $inicio)->modify('+30 minutes'),
            'motivo'         => fake()->randomElement([
                'Consulta general', 'Vacunación anual', 'Desparasitación',
                'Control post-operatorio', 'Alergia cutánea',
            ]),
            'estado'         => 'pendiente',
        ];
    }
}