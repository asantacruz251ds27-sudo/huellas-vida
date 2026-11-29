<?php

namespace Database\Factories;

use App\Models\Cita;
use Illuminate\Database\Eloquent\Factories\Factory;

class AtencionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cita_id'       => Cita::factory(),
            'diagnostico'   => fake()->randomElement([
                'Otitis externa leve', 'Gastroenteritis parasitaria',
                'Dermatitis alérgica por pulgas', 'Paciente sano — esquema de vacunación al día',
                'Gingivitis leve',
            ]),
            'tratamiento'   => fake()->randomElement([
                'Limpieza ótica cada 12h por 7 días', 'Antiparasitario oral dosis única',
                'Pipeta antipulgas + shampoo medicado', 'Refuerzo óctuple aplicado',
                'Profilaxis dental recomendada',
            ]),
            'observaciones' => fake()->optional()->sentence(),
        ];
    }
}