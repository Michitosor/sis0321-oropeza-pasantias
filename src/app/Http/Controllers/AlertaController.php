<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AlertaController extends Controller
{
    public function index()
    {
        // Las alertas se derivan de v_alertas (RN-04, RN-05)
        // Solo aparecen practicantes con saldo < meta
        // Meta NULL no aparece
        $alertas = DB::table('v_alertas')->orderBy('brecha', 'desc')->get();
        return view('alertas.index', compact('alertas'));
    }
}