<?php

namespace Database\Seeders;

use App\Models\Atencion;
use App\Models\Cita;
use App\Models\Mascota;
use App\Models\Veterinario;
use Illuminate\Database\Seeder;

class CitaSeeder extends Seeder
{
    public function run(): void
    {
        $mascotas = Mascota::pluck('id');
        $turnos = ['08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30'];
        $ocupados = [];

        foreach (Veterinario::where('activo', true)->get() as $vet) {
            foreach (range(-3, 3) as $dia) {
                $fecha = today()->addDays($dia);
                if ($fecha->isWeekend()) {
                    continue;
                }

                foreach ($turnos as $hora) {
                    if (fake()->boolean(40)) {
                        continue;
                    }

                    $inicio = $fecha->copy()->setTimeFromTimeString($hora);
                    do {
                        $mascotaId = $mascotas->random();
                    } while (isset($ocupados["$mascotaId|$inicio"]));
                    $ocupados["$mascotaId|$inicio"] = true;

                    $estado = $inicio->isPast()
                        ? (fake()->boolean(85) ? 'atendida' : 'cancelada')
                        : fake()->randomElement(['pendiente', 'confirmada']);

                    $cita = Cita::create([
                        'mascota_id'     => $mascotaId,
                        'veterinario_id' => $vet->id,
                        'fecha_hora'     => $inicio,
                        'fecha_hora_fin' => $inicio->copy()->addMinutes(30),
                        'motivo'         => fake()->randomElement([
                            'Consulta general', 'Vacunación anual', 'Desparasitación',
                            'Control post-operatorio', 'Alergia cutánea', 'Limpieza dental',
                        ]),
                        'estado'         => $estado,
                    ]);

                    if ($estado === 'atendida') {
                        Atencion::factory()->create(['cita_id' => $cita->id]);
                    }
                }
            }
        }
    }
}