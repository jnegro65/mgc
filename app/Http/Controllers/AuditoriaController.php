<?php

namespace App\Http\Controllers;

use App\Models\Poliza;
use App\Models\Vendedor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditoriaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Poliza::with(['cliente', 'vendedor']);

        if ($request->filled('vendedor_id')) {
            $query->where('vendedor_id', $request->integer('vendedor_id'));
        }

        $polizas = $query->orderBy('vigencia_hasta')->get()
            ->filter(fn (Poliza $p) => $p->tiene_inconsistencias)
            ->values();

        if ($request->filled('tipo')) {
            $tipo = $request->string('tipo')->toString();
            $polizas = $polizas->filter(function (Poliza $p) use ($tipo) {
                return collect($p->datos_faltantes)->contains(fn ($e) => str_contains($e, $tipo));
            })->values();
        }

        return view('auditoria.index', [
            'polizas' => $polizas,
            'vendedores' => Vendedor::orderBy('nick')->get(),
            'filtros' => $request->only(['vendedor_id', 'tipo']),
        ]);
    }
}
