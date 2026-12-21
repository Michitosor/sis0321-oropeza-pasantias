<?php

namespace App\Http\Controllers;

use App\Models\Practicante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PracticanteController extends Controller

{   
    public function index()
    {
        // El saldo se lee de la vista, no se recalcula (RN-01)
        $practicantes = DB::table('v_horas')->orderBy('id')->get();

        return view('practicantes.index', compact('practicantes'));
    }
     public function create()
    {
        return view('practicantes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:practicantes,nombre|max:100',
            'meta_horas' => 'nullable|integer|min:0',
        ]);
        Practicante::create([
            'nombre' => $request->nombre,
            'meta_horas' => $request->meta_horas,
        ]);

        return redirect()->route('practicantes.create')->with('success', 'Practicante registrado correctamente.');
    }
}