<?php

namespace App\Http\Controllers;

use App\Models\Practicante;
use App\Models\RegistroHora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistroHoraController extends Controller
{
    // H2: Formulario de carga
    public function create()
    {
        $practicantes = Practicante::all();
        return view('registro-horas.create', compact('practicantes'));
    }

    // H2: Validar y guardar carga
    public function store(Request $request)
    {
        $request->validate([
            'practicante_id' => 'required|exists:practicantes,id',
            'fecha' => 'required|date|before_or_equal:today',
            'horas' => 'required|integer|min:1',
        ]);
        $horas_existentes = RegistroHora::where('practicante_id', $request->practicante_id)
                                        ->where('fecha', $request->fecha)
                                        ->where('tipo', 'CARGA')
                                        ->whereNull('deleted_at')
                                        ->sum('horas');

        if ($horas_existentes + $request->horas > 8) {
            return back()->withErrors([
                'horas' => 'No se pueden registrar más de 8 horas de carga en un mismo día. Ya tiene ' . $horas_existentes . 'h cargadas para esta fecha.'
            ])->withInput();
        }

        RegistroHora::create([
            'practicante_id' => $request->practicante_id,
            'fecha' => $request->fecha,
            'horas' => $request->horas,
            'tipo' => 'CARGA',
        ]);

        return redirect()->route('practicantes.index')->with('success', 'Horas cargadas correctamente.');
    }

    // H3: Formulario de descuento
    public function createDescuento()
    {
        $practicantes = Practicante::all();
        return view('registro-horas.descuento', compact('practicantes'));
    }

    // H3: Validar y guardar descuento
    public function storeDescuento(Request $request)
    {
        $request->validate([
            'practicante_id' => 'required|exists:practicantes,id',
            'fecha' => 'required|date|before_or_equal:today',
            'horas' => 'required|integer|min:1',
        ]);

        // Validar saldo total global del practicante (RN-02)
        $saldo_actual = (int) DB::table('v_horas')
            ->where('id', $request->practicante_id)
            ->value('saldo');

        if ($saldo_actual < $request->horas) {
            return back()->withErrors([
                'horas' => 'Saldo insuficiente. El practicante tiene ' . $saldo_actual . ' h acumuladas.'
            ])->withInput();
        }

        // Validar que no se descuente más de lo cargado en ESE día específico (RN-03 corregida)
        $cargas_fecha = RegistroHora::where('practicante_id', $request->practicante_id)
            ->where('fecha', $request->fecha)
            ->where('tipo', 'CARGA')
            ->whereNull('deleted_at')
            ->sum('horas');

        $descuentos_fecha = RegistroHora::where('practicante_id', $request->practicante_id)
            ->where('fecha', $request->fecha)
            ->where('tipo', 'DESCUENTO')
            ->whereNull('deleted_at')
            ->sum('horas');

        $saldo_dia = $cargas_fecha - $descuentos_fecha;

        if ($request->horas > $saldo_dia) {
            return back()->withErrors([
                'horas' => 'No se pueden descontar más horas de las cargadas en esa fecha. Cargas: ' . $cargas_fecha . ' h, Descuentos previos: ' . $descuentos_fecha . ' h.'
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

        return redirect()->route('practicantes.index')
            ->with('success', 'Descuento registrado correctamente.');
    }
}