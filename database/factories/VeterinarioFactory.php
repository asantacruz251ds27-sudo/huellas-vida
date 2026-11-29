<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VeterinarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dni'          => fake()->unique()->numerify('########'),
            'nombres'      => fake()->firstName(),
            'apellidos'    => fake()->lastName() . ' ' . fake()->lastName(),
            'especialidad' => fake()->randomElement([
                'Medicina General Veterinaria', 'Cirugía Veterinaria',
                'Dermatología Animal', 'Vacunación y Prevención', 'Odontología Veterinaria',
            ]),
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