<?php

namespace Database\Seeders;

use App\Models\BloqueHorario;
use App\Models\User;
use App\Models\Veterinario;
use Illuminate\Database\Seeder;

class VeterinarioSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::where('email', 'veterinario@huellasvida.test')->first();

        Veterinario::factory()->create([
            'user_id'      => $usuario->id,
            'nombres'      => 'Rosa',
            'apellidos'    => 'Huamán Quispe',
            'especialidad' => 'Medicina General Veterinaria',
        ]);

        Veterinario::factory()->count(4)->create();
        Veterinario::factory()->inactivo()->create(); // para probar reglas de inactivos

        foreach (Veterinario::where('activo', true)->get() as $vet) {
            foreach (range(1, 5) as $dia) {
                BloqueHorario::create([
                    'veterinario_id' => $vet->id,
                    'dia_semana'     => $dia,
                    'hora_inicio'    => '08:00:00',
                    'hora_fin'       => '13:00:00',
                    'activo'         => true,
                ]);
            }
        }
    }
}