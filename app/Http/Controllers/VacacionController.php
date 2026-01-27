<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use App\Models\Tipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VacacionController extends Controller
{
    private function generarNombreSeguro($titulo)
    {
        $titulo = strtolower($titulo);
        $titulo = str_replace(' ', '-', $titulo);
        $titulo = preg_replace('/[^a-z0-9-]/', '', $titulo);
        $titulo = substr($titulo, 0, 50);
        $titulo = trim($titulo, '-');
        
        return $titulo;
    }

    public function index(Request $request)
    {
        $query = Vacacion::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('titulo', 'like', "%{$search}%")
                  ->orWhere('descripcion', 'like', "%{$search}%")
                  ->orWhere('pais', 'like', "%{$search}%");
        }

        if ($request->filled('min_price')) {
            $query->where('precio', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('precio', '<=', $request->input('max_price'));
        }
        
        $vacaciones = $query->with('fotos', 'tipo')->paginate(6);

        return view('vacaciones.index', compact('vacaciones'));
    }

    public function show(Vacacion $vacacion)
    {
        $vacacion->load(['fotos', 'tipo', 'comentarios.user']);
        return view('vacaciones.show', compact('vacacion'));
    }

    public function create()
    {
        $tipos = Tipo::all();
        return view('vacaciones.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'precio' => 'required|numeric|min:0',
                'tipo_id' => 'required|exists:tipos,id',
                'pais' => 'required|string|max:255',
                'fotos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $vacacion = Vacacion::create($validated);

            if ($request->hasFile('fotos')) {
                $contador = 1;
                foreach ($request->file('fotos') as $foto) {
                    $titulo = $this->generarNombreSeguro($vacacion->titulo);
                    $extension = $foto->getClientOriginalExtension();
                    $nombreArchivo = "{$titulo}_{$contador}.{$extension}";
                    $path = $foto->storeAs('vacaciones', $nombreArchivo, 'public');
                    $vacacion->fotos()->create(['ruta' => $path]);
                    $contador++;
                }
            }

            return redirect()->route('vacaciones.index')->with('success', 'Paquete creado con éxito.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear el paquete: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Vacacion $vacacion)
    {
        $tipos = Tipo::all();
        return view('vacaciones.edit', compact('vacacion', 'tipos'));
    }

    public function update(Request $request, Vacacion $vacacion)
    {
        try {
            $validated = $request->validate([
                 'titulo' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'precio' => 'required|numeric|min:0',
                'tipo_id' => 'required|exists:tipos,id',
                'pais' => 'required|string|max:255',
            ]);

            $vacacion->update($validated);

            if ($request->hasFile('new_fotos')) {
                $contador = $vacacion->fotos->count() + 1;
                foreach ($request->file('new_fotos') as $foto) {
                    $titulo = $this->generarNombreSeguro($vacacion->titulo);
                    $extension = $foto->getClientOriginalExtension();
                    $nombreArchivo = "{$titulo}_{$contador}.{$extension}";
                    $path = $foto->storeAs('vacaciones', $nombreArchivo, 'public');
                    $vacacion->fotos()->create(['ruta' => $path]);
                    $contador++;
                }
            }

            return redirect()->route('vacaciones.show', $vacacion)->with('success', 'Paquete actualizado.');
        } catch (\Exception $e) {
             return back()->with('error', 'Error al actualizar: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Vacacion $vacacion)
    {
        foreach($vacacion->fotos as $foto) {
            Storage::disk('public')->delete($foto->ruta);
            $foto->delete();
        }
        $vacacion->delete();
        return redirect()->route('vacaciones.index')->with('success', 'Paquete eliminado.');
    }
}
