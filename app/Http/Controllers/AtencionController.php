<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAtencionRequest;
use App\Http\Requests\UpdateAtencionRequest;
use App\Models\Atencion;
use App\Models\Cita;
use Illuminate\Http\Request;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with(['cita.mascota', 'cita.veterinario']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('diagnostico', 'ilike', "%{$buscar}%")
                  ->orWhere('tratamiento', 'ilike', "%{$buscar}%")
                  ->orWhereHas('cita.mascota', fn ($m) => $m->where('nombre', 'ilike', "%{$buscar}%"))
                  ->orWhereHas('cita.veterinario', fn ($v) => $v->where('apellidos', 'ilike', "%{$buscar}%")
                      ->orWhere('nombres', 'ilike', "%{$buscar}%"));
            });
        }

        if ($request->filled('fecha')) {
            $query->whereDate('created_at', $request->fecha);
        }

        $atenciones = $query->latest()->paginate(15)->withQueryString();

        return view('atenciones.index', compact('atenciones'));
    }

    public function create(Request $request)
    {
        $atencion = new Atencion(['cita_id' => $request->cita_id]);

        $citas = Cita::with(['mascota', 'veterinario'])
            ->doesntHave('atencion')
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->orderByDesc('fecha_hora')
            ->get();

        return view('atenciones.create', compact('atencion', 'citas'));
    }

    public function store(StoreAtencionRequest $request)
    {
        $atencion = Atencion::create($request->validated());

        $atencion->cita->update(['estado' => 'atendida']);

        return redirect()
            ->route('atenciones.show', $atencion)
            ->with('exito', 'Atención clínica registrada correctamente.');
    }

    public function show(Atencion $atencion)
    {
        $atencion->load(['cita.mascota.propietario', 'cita.veterinario']);

        return view('atenciones.show', compact('atencion'));
    }

    public function edit(Atencion $atencion)
    {
        $atencion->load(['cita.mascota', 'cita.veterinario']);

        return view('atenciones.edit', compact('atencion'));
    }

    public function update(UpdateAtencionRequest $request, Atencion $atencion)
    {
        $atencion->update($request->validated());

        return redirect()
            ->route('atenciones.show', $atencion)
            ->with('exito', 'Atención clínica actualizada correctamente.');
    }
}