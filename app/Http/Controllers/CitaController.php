<?php

namespace App\Http\Controllers;

use App\Http\Requests\CitaRequest;
use App\Http\Requests\StoreCitaRequest;
use App\Http\Requests\UpdateCitaRequest;
use App\Models\Cita;
use App\Models\Mascota;
use App\Models\Veterinario;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha'       => ['nullable', 'date_format:Y-m-d'],
            'estado'      => ['nullable', Rule::in(Cita::ESTADOS)],
            'veterinario' => ['nullable', 'integer'],
        ], [
            'fecha.date_format' => 'La fecha del filtro no es válida.',
            'estado.in'         => 'El estado del filtro no es válido.',
        ]);

        $citas = Cita::query()
            ->visiblesPara($request->user())
            ->with(['mascota.propietario', 'veterinario'])
            ->when($request->filled('fecha'),
                fn ($q) => $q->delDia(Carbon::parse($request->input('fecha'))))
            ->when($request->filled('estado'),
                fn ($q) => $q->where('estado', $request->input('estado')))
            ->when($request->filled('veterinario'),
                fn ($q) => $q->where('veterinario_id', $request->input('veterinario')))
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->whereHas('mascota', function ($m) use ($buscar) {
                    $m->where('nombre', 'ilike', "%$buscar%")
                      ->orWhereHas('propietario', function ($p) use ($buscar) {
                          $p->where(function ($p) use ($buscar) {
                              $p->where('apellidos', 'ilike', "%$buscar%")
                                ->orWhere('dni', 'like', "$buscar%");
                          });
                      });
                });
            })
            ->orderByDesc('fecha_hora')
            ->paginate(15)
            ->withQueryString();

        return view('citas.index', [
            'citas'        => $citas,
            'veterinarios' => Veterinario::orderBy('apellidos')->get(),
        ]);
    }

    public function create(Request $request)
    {
        //
    }

    public function store(StoreCitaRequest $request)
    {
        //
    }

    public function show(Cita $cita)
    {
        //
    }

    public function edit(Cita $cita)
    {
        //
    }

    public function update(UpdateCitaRequest $request, Cita $cita)
    {
        //
    }
}