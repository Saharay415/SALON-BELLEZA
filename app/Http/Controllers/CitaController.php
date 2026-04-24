<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    public function index()
    {
        $citas = Cita::where('user_id', Auth::id())
            ->with('servicio')
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('citas.index', compact('citas'));
    }

    public function create()
    {
        $servicios = Servicio::orderBy('nombre')->get();

        return view('citas.create', compact('servicios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'servicio_id' => 'required|exists:servicios,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required',
        ]);

        $cita = Cita::create([
            'user_id' => Auth::id(),
            'servicio_id' => $request->servicio_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'estado' => 'pendiente',
        ]);

        $cita->servicios()->sync([$request->servicio_id]);

        return redirect()->route('citas.index')->with('success', 'Cita reservada con exito.');
    }

    public function destroy(Cita $cita)
    {
        if ($cita->user_id !== Auth::id()) {
            abort(403);
        }

        $cita->delete();

        return redirect()->route('citas.index')->with('success', 'Cita cancelada.');
    }
}
