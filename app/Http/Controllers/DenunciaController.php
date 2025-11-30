<?php

namespace App\Http\Controllers;

use App\Models\Denuncia;
use Illuminate\Http\Request;


class DenunciaController extends Controller
{
    // Mostrar todas las denuncias (con paginación + búsqueda)
    public function index(Request $request)
    {
        $search = $request->input('search');

        $denuncias = Denuncia::when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('titulo', 'like', "%{$search}%")
                    ->orWhere('ciudadano', 'like', "%{$search}%")
                    ->orWhere('ubicacion', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(2);

        return view('denuncias.index', compact('denuncias', 'search'));
    }

    // Guardar denuncia
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:100',
            'descripcion' => 'required|max:255',
            'ubicacion' => 'required|max:150',
            'estado' => 'required|max:20',
            'ciudadano' => 'required|max:100',
            'telefono_ciudadano' => 'required|digits:9|regex:/^9[0-9]{8}$/',
        ]);

        Denuncia::create($request->all());

        return redirect()->route('denuncias.index')->with('success', 'Denuncia registrada correctamente.');
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|max:100',
            'descripcion' => 'required|max:255',
            'ubicacion' => 'required|max:150',
            'estado' => 'required|max:20',
            'ciudadano' => 'required|max:100',
            'telefono_ciudadano' => 'required|max:15',
        ]);

        $denuncia = Denuncia::findOrFail($id);
        $denuncia->update($request->all());

        return redirect()->route('denuncias.index')->with('success', 'Denuncia actualizada correctamente.');
    }

    // Eliminar
    public function destroy($id)
    {
        Denuncia::destroy($id);
        return redirect()->route('denuncias.index')->with('success', 'Denuncia eliminada correctamente.');
    }
}
