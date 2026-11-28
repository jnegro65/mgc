<?php

namespace App\Http\Controllers;

use App\Models\Vendedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendedorController extends Controller
{
    public function index(): View
    {
        $vendedores = Vendedor::with('polizas')
            ->get()
            ->sortByDesc(fn ($v) => $v->metricas['totales'])
            ->values();

        return view('vendedores.index', [
            'vendedores' => $vendedores,
        ]);
    }

    public function create(): View
    {
        return view('vendedores.form', [
            'vendedor' => new Vendedor(['estado' => 'Activo']),
            'estados' => Vendedor::ESTADOS,
            'esEdicion' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVendedor($request);
        $data['nick'] = mb_strtoupper(trim($data['nick']));

        $vendedor = Vendedor::create($data);

        return redirect()
            ->route('vendedores.index')
            ->with('success', "Vendedor {$vendedor->nick} creado correctamente.");
    }

    public function edit(Vendedor $vendedor): View
    {
        return view('vendedores.form', [
            'vendedor' => $vendedor,
            'estados' => Vendedor::ESTADOS,
            'esEdicion' => true,
        ]);
    }

    public function update(Request $request, Vendedor $vendedor): RedirectResponse
    {
        $data = $this->validateVendedor($request, $vendedor->id);
        $data['nick'] = mb_strtoupper(trim($data['nick']));

        $vendedor->update($data);

        return redirect()
            ->route('vendedores.index')
            ->with('success', "Vendedor {$vendedor->nick} actualizado correctamente.");
    }

    public function destroy(Vendedor $vendedor): RedirectResponse
    {
        $nick = $vendedor->nick;
        $vendedor->delete();

        return redirect()
            ->route('vendedores.index')
            ->with('success', "Vendedor {$nick} eliminado.");
    }

    private function validateVendedor(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nick' => ['required', 'string', 'max:60', 'unique:vendedores,nick,' . ($ignoreId ?? 'NULL')],
            'nombre_completo' => ['nullable', 'string', 'max:150'],
            'dni_cuit' => ['nullable', 'string', 'max:30'],
            'telefono' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'porcentaje_comision' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'estado' => ['required', 'in:Activo,Inactivo,Pendiente Asignar'],
            'notas' => ['nullable', 'string'],
        ]);
    }
}
