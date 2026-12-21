<?php

namespace App\Http\Controllers;

use App\Models\Practicante;
use App\Models\RegistroHora;
use Illuminate\Http\Request;

class RegistroHoraController extends Controller
{
    public function create()
    {
        $practicantes = Practicante::all();
        return view('registro-horas.create', compact('practicantes'));
    }
        public function store(Request $request)
    {
        $request->validate([
            'practicante_id' => 'required|exists:practicantes,id',
            'fecha' => 'required|date|before_or_equal:today',
            'horas' => 'required|integer|min:1',
        ]);
        // Consultamos cuantas horas tiene
        $horas_existentes = RegistroHora::where('practicante_id', $request->practicante_id)
                                        ->where('fecha', $request->fecha)
                                        ->sum('horas');
        if ($horas_existentes + $request->horas > 8) {
            return back()->withErrors([
                'horas' => 'No se pueden registrar mas de 8 horas en un mismo dia. Ya tiene ' . $horas_existentes . 'h registradas para esta fecha.'
            ])->withInput();
        }
        RegistroHora::create([
            'practicante_id' => $request->practicante_id,
            'fecha' => $request->fecha,
            'horas' => $request->horas,
            'tipo' => 'CARGA',
        ]);
        return redirect()->route('registro-horas.create')->with('success', 'Horas cargadas correctamente.');
    }
}