<?php

namespace App\Http\Controllers;

use App\Models\Practicante;
use App\Models\RegistroHora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
     //h3
    public function createDescuento()
    {
        $practicantes = Practicante::all();
        return view('registro-horas.descuento', compact('practicantes'));
    }
       public function storeDescuento(Request $request)
    {
        $request->validate([
            'practicante_id' => 'required|exists:practicantes,id',
            'fecha' => 'required|date|before_or_equal:today',
            'horas' => 'required|integer|min:1',
        ]);

        // 2. Saldo real leído de la vista RN-01
        $saldo_actual = (int) DB::table('v_horas')
            ->where('id', $request->practicante_id)
            ->value('saldo');

        // Rechazo por saldo insuficiente (RN-02: no se escribe nada)
        if ($saldo_actual < $request->horas) {
            return back()->withErrors([
                'horas' => 'Saldo insuficiente. El practicante tiene ' . $saldo_actual . ' h acumuladas.'
            ])->withInput();
        }
        $horas_fecha = RegistroHora::where('practicante_id', $request->practicante_id)
            ->where('fecha', $request->fecha)
            ->whereNull('deleted_at')
            ->sum('horas');

        if ($horas_fecha + $request->horas > 8) {
            return back()->withErrors([
                'horas' => 'No se pueden imputar más de 8 h a una misma fecha. Ya hay ' . $horas_fecha . ' h en esa fecha.'
            ])->withInput();
        }
        DB::transaction(function () use ($request) {
            RegistroHora::create([
                'practicante_id' => $request->practicante_id,
                'fecha' => $request->fecha,
                'horas' => $request->horas,
                'tipo' => 'DESCUENTO',
            ]);
        });

        return redirect()->route('registro-horas.descuento.create')
            ->with('success', 'Descuento registrado correctamente.');
    }
}
