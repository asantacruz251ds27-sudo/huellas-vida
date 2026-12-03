<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCitaRequest;
use App\Http\Requests\UpdateCitaRequest;
use App\Models\Cita;
use App\Models\Mascota;
use App\Models\Veterinario;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $query = Cita::with(['mascota.propietario', 'veterinario']);

        if ($request->filled('buscar')) {
            $buscar =$request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('motivo', 'ilike', "\%{$buscar}%")
                  ->orWhereHas('mascota', fn ($m) => $m->where('nombre', 'ilike', "\%{$buscar}%"))
                  ->orWhereHas('veterinario', fn ($v) => $v->where('apellidos', 'ilike', "\%{$buscar}%")
                      ->orWhere('nombres', 'ilike', "%{$buscar}%"));
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado',$request->estado);
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha_hora',$request->fecha);
        }

        $citas =$query->orderByDesc('fecha_hora')->paginate(15)->withQueryString();

        return view('citas.index', compact('citas'));
    }

    public function create()
    {
        $cita = new Cita(['estado' => 'pendiente']);
        $mascotas = Mascota::with('propietario')->orderBy('nombre')->get();$veterinarios = Veterinario::where('activo', true)->orderBy('apellidos')->get();

        return view('citas.create', compact('cita', 'mascotas', 'veterinarios'));
    }

    public function store(StoreCitaRequest $request)
    {
        $datos =$request->validated();
        $datos['estado'] =$datos['estado'] ?? 'pendiente';

        $cita = Cita::create($datos);

        return redirect()
            ->route('citas.show', $cita)
            ->with('exito', 'Cita registrada correctamente.');
    }

    public function show(Cita $cita)
    {
        $cita->load(['mascota.propietario', 'veterinario', 'atencion']);

        return view('citas.show', compact('cita'));
    }

    public function edit(Cita $cita)
    {
        $mascotas = Mascota::with('propietario')->orderBy('nombre')->get();$veterinarios = Veterinario::where('activo', true)->orderBy('apellidos')->get();

        return view('citas.edit', compact('cita', 'mascotas', 'veterinarios'));
    }

    public function update(UpdateCitaRequest $request, Cita$cita)
    {
        $cita->update($request->validated());

        return redirect()
            ->route('citas.show', $cita)
            ->with('exito', 'Cita actualizada correctamente.');
    }

    public function cambiarEstado(Request $request, Cita$cita)
    {
        $request->validate([
            'estado' => ['required', 'in:pendiente,confirmada,atendida,cancelada'],
            'motivo_cancelacion' => ['nullable', 'string', 'max:255'],
        ]);

        $cita->update([
            'estado' => $request->estado,
            'motivo_cancelacion' => $request->estado === 'cancelada' ?$request->motivo_cancelacion : null,
        ]);

        return back()->with('exito', 'Estado de la cita actualizado.');
    }
}