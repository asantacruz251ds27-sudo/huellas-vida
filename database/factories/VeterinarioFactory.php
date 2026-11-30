<?php

namespace Database\Factories;

use App\Models\Veterinario;
use Illuminate\Database\Eloquent\Factories\Factory;

class VeterinarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dni'          => fake()->unique()->numerify('########'),
            'nombres'      => fake()->firstName(),
            'apellidos'    => fake()->lastName() . ' ' . fake()->lastName(),
            'especialidad' => fake()->randomElement(Veterinario::ESPECIALIDADES),
            'colegiatura'  => fake()->unique()->numerify('CMVP-#####'),
            'telefono'     => fake()->numerify('9########'),
            'activo'       => true,
        ];
    }

    public function inactivo(): static
    {
        return $this->state(fn () => ['activo' => false]);
    }
}