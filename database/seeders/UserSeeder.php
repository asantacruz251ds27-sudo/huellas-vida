<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // La contraseña de los tres usuarios es: password
        User::factory()->create([
            'name'  => 'Administrador',
            'email' => 'admin@huellasvida.test',
            'rol'   => 'administrador',
        ]);

        User::factory()->create([
            'name'  => 'Dra. Rosa Huamán',
            'email' => 'veterinario@huellasvida.test',
            'rol'   => 'veterinario',
        ]);

        User::factory()->create([
            'name'  => 'Recepción',
            'email' => 'recepcion@huellasvida.test',
            'rol'   => 'recepcion',
        ]);
    }
}