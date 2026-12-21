<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AlertaController extends Controller
{
    public function index()
{
    $alertas = DB::table('v_alertas')->orderBy('brecha', 'desc')->get();

    $resumen = DB::table('v_alertas')
        ->selectRaw('COUNT(*) as total_en_alerta, COALESCE(SUM(brecha), 0) as brecha_total')
        ->first();

    return view('alertas.index', compact('alertas', 'resumen'));
}
}