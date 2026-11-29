<?php

namespace Database\Factories;

use App\Models\Propietario;
use Illuminate\Database\Eloquent\Factories\Factory;

class MascotaFactory extends Factory
{
    public function definition(): array
    {
        $especie = fake()->randomElement(['Perro', 'Gato', 'Conejo', 'Ave']);
        $razas = [
            'Perro'  => ['Mestizo', 'Labrador', 'Shih Tzu', 'Schnauzer', 'Pastor Alemán'],
            'Gato'   => ['Mestizo', 'Siamés', 'Persa', 'Angora'],
            'Conejo' => ['Cabeza de León', 'Holandés'],
            'Ave'    => ['Periquito', 'Canario'],
        ];

        return [
            'propietario_id'   => Propietario::factory(),
            'nombre'           => fake()->randomElement(['Firulais', 'Luna', 'Max', 'Milo', 'Kira', 'Rocky', 'Simba', 'Nala', 'Toby', 'Coco']),
            'especie'          => $especie,
            'raza'             => fake()->randomElement($razas[$especie]),
            'sexo'             => fake()->randomElement(['M', 'H']),
            'fecha_nacimiento' => fake()->dateTimeBetween('-12 years', '-2 months')->format('Y-m-d'),
            'activo'           => true,
        ];
    }
}