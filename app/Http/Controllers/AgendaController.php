<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Veterinario;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha'       => ['nullable', 'date_format:Y-m-d'],
            'veterinario' => ['nullable', 'integer'],
        ]);

        $usuario = $request->user();
        $esVeterinario = $usuario->tieneRol('veterinario');
        $dia = $request->filled('fecha')
            ? Carbon::parse($request->input('fecha'))
            : today();

        $veterinarios = Veterinario::activos()->orderBy('apellidos')->get();
        $veterinario = $esVeterinario
            ? $usuario->veterinario
            : ($veterinarios->firstWhere('id', $request->integer('veterinario'))
                ?? $veterinarios->first());

        abort_if(! $veterinario, 403,
            'Tu cuenta no está vinculada a una ficha de veterinario. Pide al administrador que la vincule.');

        $citas = Cita::query()
            ->where('veterinario_id', $veterinario->id)
            ->delDia($dia)
            ->where('estado', '!=', 'cancelada')
            ->with('mascota.propietario')
            ->get()
            ->keyBy(fn ($cita) => $cita->fecha_hora->format('H:i'));

        return view('agenda.index', [
            'dia'           => $dia,
            'anterior'      => $dia->copy()->subDay(),
            'siguiente'     => $dia->copy()->addDay(),
            'veterinario'   => $veterinario,
            'veterinarios'  => $veterinarios,
            'esVeterinario' => $esVeterinario,
            'turnos'        => Cita::turnos(),
            'citas'         => $citas,
        ]);
    }
}