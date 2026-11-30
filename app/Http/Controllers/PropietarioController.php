<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropietarioRequest;
use App\Http\Requests\UpdatePropietarioRequest;
use App\Models\Propietario;
use Illuminate\Http\Request;

class PropietarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $propietarios = Propietario::query()
            ->withCount('mascotas')
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where('dni', 'like', "$buscar%")
                         ->orWhere('apellidos', 'ilike', "%$buscar%");
            })
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        return view('propietarios.index', compact('propietarios', 'buscar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('propietarios.create', ['propietario' => new Propietario()]);
    }

    public function store(StorePropietarioRequest $request)
    {
        $propietario = Propietario::create($request->validated());

        return redirect()->route('propietarios.show', $propietario)
            ->with('ok', 'Propietario registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Propietario $propietario)
    {
        $propietario->load('mascotas');

        $citas = $propietario->citas()
            ->with(['mascota', 'veterinario'])
            ->latest('fecha_hora')
            ->take(5)
            ->get();

        return view('propietarios.show', compact('propietario', 'citas'));
    }

    public function edit(Propietario $propietario)
    {
        return view('propietarios.edit', compact('propietario'));
    }

    public function update(UpdatePropietarioRequest $request, Propietario $propietario)
    {
        $propietario->update($request->validated());

        return redirect()->route('propietarios.show', $propietario)
            ->with('ok', 'Datos del propietario actualizados.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Propietario $propietario)
    {
        if ($propietario->mascotas()->exists() || $propietario->citas()->exists()) {
            return back()->with(
                'error',
                'No se puede eliminar: el propietario tiene mascotas o citas registradas.'
            );
        }

        $propietario->delete();

        return redirect()->route('propietarios.index')
            ->with('ok', 'Propietario eliminado.');
    }
}
