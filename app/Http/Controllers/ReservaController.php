<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller
{
    public function index()
    {

        if (Auth::user()->rol === 'admin') {
            $reservas = Reserva::with(['vacacion', 'user'])->paginate(6);
        } else {
            $reservas = Reserva::where('user_id', Auth::id())->with('vacacion')->paginate(6);
        }
        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {

        $vacaciones = Vacacion::all();
        return view('reservas.create', compact('vacaciones'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'vacacion_id' => 'required|exists:vacacions,id',
            ]);

            Reserva::create([
                'user_id' => Auth::id(),
                'vacacion_id' => $request->vacacion_id,

            ]);

            return back()->with('success', 'Reserva realizada con éxito. Ahora puedes comentar.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al reservar: ' . $e->getMessage());
        }
    }

    public function show(Reserva $reserva)
    {
        $this->authorize('view', $reserva);
        return view('reservas.show', compact('reserva'));
    }

    public function edit(Reserva $reserva)
    {
        $this->authorize('update', $reserva);
        $vacaciones = Vacacion::all();
        return view('reservas.edit', compact('reserva', 'vacaciones'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $this->authorize('update', $reserva);
        
        $request->validate([
            'vacacion_id' => 'required|exists:vacacions,id',
        ]);

        $reserva->update($request->only('vacacion_id'));

        return redirect()->route('reservas.index')->with('success', 'Reserva actualizada.');
    }

    public function destroy(Reserva $reserva)
    {
        $this->authorize('delete', $reserva);
        $reserva->delete();
        return back()->with('success', 'Reserva cancelada.');
    }
}
