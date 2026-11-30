<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMascotaRequest;
use App\Http\Requests\UpdateMascotaRequest;
use App\Models\Mascota;
use App\Models\Propietario;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    public function index(Request $request)
    {
        $buscar  = trim((string) $request->query('buscar'));
        $especie = $request->query('especie');
        $estado  = $request->query('estado', 'activos');

        $mascotas = Mascota::with('propietario')
            ->when($estado === 'activos', fn ($q) => $q->where('activo', true))
            ->when($estado === 'inactivos', fn ($q) => $q->where('activo', false))
            ->when($especie, fn ($q) => $q->where('especie', $especie))
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->where(function ($sub) use ($buscar) {
                    $sub->where('nombre', 'ilike', "%{$buscar}%")
                        ->orWhere('raza', 'ilike', "%{$buscar}%")
                        ->orWhereHas('propietario', function ($p) use ($buscar) {
                            $p->where('dni', 'ilike', "%{$buscar}%")
                              ->orWhere('apellidos', 'ilike', "%{$buscar}%");
                        });
                });
            })
            ->orderBy('nombre')
            ->get();

        $especies = Mascota::distinct()->orderBy('especie')->pluck('especie');

        return view('mascotas.index', compact('mascotas', 'buscar', 'especie', 'estado', 'especies'));
    }

    public function create(Request $request)
    {
        $propietarios = Propietario::where('activo', true)
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        $propietarioId = $request->query('propietario_id');

        return view('mascotas.create', compact('propietarios', 'propietarioId'));
    }

    public function store(StoreMascotaRequest $request)
    {
        $mascota = Mascota::create($request->validated());

        return redirect()
            ->route('mascotas.show', $mascota)
            ->with('exito', 'Mascota registrada correctamente.');
    }

    public function show(Mascota $mascota)
    {
        $mascota->load(['propietario', 'citas.veterinario', 'atenciones.cita.veterinario']);

        return view('mascotas.show', compact('mascota'));
    }

    public function edit(Mascota $mascota)
    {
        $propietarios = Propietario::where('activo', true)
            ->orWhere('id', $mascota->propietario_id)
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        return view('mascotas.edit', compact('mascota', 'propietarios'));
    }

    public function update(UpdateMascotaRequest $request, Mascota $mascota)
    {
        $mascota->update($request->validated());

        return redirect()
            ->route('mascotas.show', $mascota)
            ->with('exito', 'Datos de la mascota actualizados.');
    }

    public function cambiarEstado(Mascota $mascota)
    {
        $mascota->update(['activo' => ! $mascota->activo]);

        return back()->with('exito', $mascota->activo ? 'Mascota activada.' : 'Mascota desactivada.');
    }
}