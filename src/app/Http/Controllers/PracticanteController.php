<?php

namespace App\Http\Controllers;

use App\Models\Practicante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PracticanteController extends Controller
{
    public function index()
{
    $practicantes = DB::table('v_horas')->orderBy('id')->get();

    $resumen = DB::table('v_alertas')
        ->selectRaw('COUNT(*) as total_en_alerta, COALESCE(SUM(brecha), 0) as brecha_total')
        ->first();

    return view('practicantes.index', compact('practicantes', 'resumen'));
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

        return redirect()->route('practicantes.index')
            ->with('success', 'Practicante registrado correctamente.');
    }

    public function edit($id)
    {
        $practicante = Practicante::findOrFail($id);

        return view('practicantes.edit', compact('practicante'));
    }
    public function update(Request $request, $id)
    {
        $practicante = Practicante::findOrFail($id);

        $datos = $request->validate([
            'meta_horas' => 'nullable|integer|min:0',
        ]);

        $practicante->update([
            'meta_horas' => $datos['meta_horas'] ?? null,
        ]);

        return redirect()->route('practicantes.index')
            ->with('success', 'Meta actualizada correctamente.');
    }
}