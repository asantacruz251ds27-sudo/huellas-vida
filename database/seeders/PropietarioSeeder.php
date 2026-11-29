<?php

namespace Database\Seeders;

use App\Models\Mascota;
use App\Models\Propietario;
use Illuminate\Database\Seeder;

class PropietarioSeeder extends Seeder
{
    public function run(): void
    {
        Propietario::factory()
            ->count(40)
            ->create()
            ->each(function (Propietario $propietario) {
                Mascota::factory()
                    ->count(fake()->numberBetween(1, 3))
                    ->create(['propietario_id' => $propietario->id]);
            });
    }
}