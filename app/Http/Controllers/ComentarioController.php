<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    public function index()
    {

        if (Auth::user()->rol === 'admin') {
            $comentarios = Comentario::with(['user', 'vacacion'])->latest()->paginate(10);
        } else {
            $comentarios = Comentario::where('user_id', Auth::id())->with('vacacion')->latest()->paginate(10);
        }
        return view('comentarios.index', compact('comentarios'));
    }

    public function create()
    {

        return view('comentarios.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'vacacion_id' => 'required|exists:vacacions,id',
                'texto' => 'required|string|max:1000',
            ]);

            $userId = Auth::id();
            $vacacionId = $request->vacacion_id;

            $hasReservation = Reserva::where('user_id', $userId)
                                     ->where('vacacion_id', $vacacionId)
                                     ->exists();

            if (!$hasReservation && Auth::user()->rol !== 'admin') {
                 return back()->with('error', 'Debes reservar este paquete para comentar.');
            }

            Comentario::create([
                'user_id' => $userId,
                'vacacion_id' => $vacacionId,
                'texto' => $request->texto,
            ]);

            return back()->with('success', 'Comentario añadido.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al comentar: ' . $e->getMessage());
        }
    }

    public function show(Comentario $comentario)
    {
        return view('comentarios.show', compact('comentario'));
    }

    public function edit(Comentario $comentario)
    {
        if ($comentario->user_id !== Auth::id()) {
            abort(403, 'No puedes editar este comentario.');
        }
        return view('comentarios.edit', compact('comentario'));
    }

    public function update(Request $request, Comentario $comentario)
    {
        if ($comentario->user_id !== Auth::id()) {
            abort(403, 'No puedes editar este comentario.');
        }

        $request->validate([
            'texto' => 'required|string|max:1000',
        ]);

        $comentario->update([
            'texto' => $request->texto,
        ]);

        return back()->with('success', 'Comentario actualizado.');
    }

    public function destroy(Comentario $comentario)
    {
        if ($comentario->user_id !== Auth::id() && Auth::user()->rol !== 'admin') {
            abort(403, 'No tienes permiso para eliminar este comentario.');
        }
        
        $comentario->delete();

        return back()->with('success', 'Comentario eliminado.');
    }
}
