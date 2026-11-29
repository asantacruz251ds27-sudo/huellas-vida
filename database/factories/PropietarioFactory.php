<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PropietarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dni'       => fake()->unique()->numerify('########'),
            'nombres'   => fake()->firstName(),
            'apellidos' => fake()->lastName() . ' ' . fake()->lastName(),
            'telefono'  => fake()->numerify('9########'),
            'direccion' => fake()->streetAddress(),
            'activo'    => true,
        ];
    }
}