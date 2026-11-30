<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Veterinario;
use App\Http\Requests\StoreVeterinarioRequest;
use App\Http\Requests\UpdateVeterinarioRequest;

class VeterinarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar       = trim($request->input('buscar', ''));
        $especialidad = $request->input('especialidad');
        $estado       = $request->input('estado', 'activos');

        $veterinarios = Veterinario::query()
            ->deEspecialidad($especialidad)
            ->when($estado === 'activos', fn ($q) => $q->activos())
            ->when($estado === 'inactivos', fn ($q) => $q->where('activo', false))
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('apellidos', 'ilike', "%$buscar%")
                      ->orWhere('dni', 'like', "$buscar%")
                      ->orWhere('colegiatura', 'ilike', "%$buscar%");
                });
            })
            ->withCount('citas')
            ->orderBy('apellidos')
            ->paginate(10)
            ->withQueryString();

        return view('veterinarios.index',
            compact('veterinarios', 'buscar', 'especialidad', 'estado'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('veterinarios.create', [
            'veterinario' => new Veterinario(),
            'cuentas'     => $this->cuentasDisponibles(),
        ]);
    }

    public function store(StoreVeterinarioRequest $request)
    {
        Veterinario::create($request->validated());

        return redirect()->route('veterinarios.index')
            ->with('ok', 'Veterinario registrado correctamente.');
    }

    // Cuentas de rol veterinario que aún no tienen ficha
    // (más la del propio veterinario, cuando se edita)
    private function cuentasDisponibles(?Veterinario $veterinario = null)
    {
        return User::where('rol', 'veterinario')
            ->where(function ($q) use ($veterinario) {
                $q->whereDoesntHave('veterinario');
                if ($veterinario?->user_id) {
                    $q->orWhere('id', $veterinario->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }

    /**
     * Display the specified resource.
     */
    public function show(Veterinario $veterinario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Veterinario $veterinario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVeterinarioRequest $request, Veterinario $veterinario)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    
}
