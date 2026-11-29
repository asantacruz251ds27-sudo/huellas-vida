<?php

namespace Database\Factories;

use App\Models\Veterinario;
use Illuminate\Database\Eloquent\Factories\Factory;

class BloqueHorarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'veterinario_id' => Veterinario::factory(),
            'dia_semana'     => fake()->numberBetween(1, 6),
            'hora_inicio'    => '08:00:00',
            'hora_fin'       => '13:00:00',
            'activo'         => true,
        ];
    }
}