<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Vendedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Cliente::with(['polizas', 'vendedorHabitual']);

        if ($request->filled('vendedor_id')) {
            $query->where('vendedor_habitual_id', $request->integer('vendedor_id'));
        }

        if ($request->filled('q')) {
            $q = trim($request->string('q')->toString());
            $query->where(function ($sub) use ($q) {
                $sub->where('codigo', 'like', "%{$q}%")
                    ->orWhere('apellido', 'like', "%{$q}%")
                    ->orWhere('nombre', 'like', "%{$q}%")
                    ->orWhere('dni_cuit', 'like', "%{$q}%")
                    ->orWhere('telefono_principal', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $clientes = $query->orderBy('apellido')->orderBy('nombre')->get();

        if ($request->filled('estado')) {
            $estado = $request->string('estado')->toString();
            $clientes = $clientes->filter(fn ($c) => $c->metricas['estado_cliente'] === $estado)->values();
        }

        return view('clientes.index', [
            'clientes' => $clientes,
            'vendedores' => Vendedor::orderBy('nick')->get(),
            'estados' => [
                Cliente::ESTADO_ACTIVO,
                Cliente::ESTADO_RENOVACION,
                Cliente::ESTADO_OPORTUNIDAD,
            ],
            'filtros' => $request->only(['q', 'estado', 'vendedor_id']),
        ]);
    }

    public function show(Cliente $cliente): View
    {
        $cliente->load(['polizas.vendedor', 'vendedorHabitual', 'recordatorios.poliza']);

        return view('clientes.show', [
            'cliente' => $cliente,
            'metricas' => $cliente->metricas,
        ]);
    }

    public function create(): View
    {
        return view('clientes.form', [
            'cliente' => new Cliente([
                'codigo' => Cliente::generarCodigo(),
                'whatsapp_opt_in' => true,
            ]),
            'vendedores' => Vendedor::orderBy('nick')->get(),
            'esEdicion' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCliente($request);
        $data['codigo'] = ! empty($data['codigo']) ? $data['codigo'] : Cliente::generarCodigo();
        $data['whatsapp_opt_in'] = $request->boolean('whatsapp_opt_in');

        $cliente = Cliente::create($data);

        return redirect()
            ->route('clientes.show', $cliente)
            ->with('success', "Cliente {$cliente->nombre_unificado} creado correctamente.");
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.form', [
            'cliente' => $cliente,
            'vendedores' => Vendedor::orderBy('nick')->get(),
            'esEdicion' => true,
        ]);
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $data = $this->validateCliente($request, $cliente->id);
        $data['whatsapp_opt_in'] = $request->boolean('whatsapp_opt_in');

        $cliente->update($data);

        return redirect()
            ->route('clientes.show', $cliente)
            ->with('success', "Cliente {$cliente->nombre_unificado} actualizado correctamente.");
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        $nombre = $cliente->nombre_unificado;
        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('success', "Cliente {$nombre} eliminado.");
    }

    private function validateCliente(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'codigo' => ['nullable', 'string', 'max:20', 'unique:clientes,codigo,' . ($ignoreId ?? 'NULL')],
            'apellido' => ['required', 'string', 'max:120'],
            'nombre' => ['required', 'string', 'max:120'],
            'dni_cuit' => ['nullable', 'string', 'max:30'],
            'telefono_principal' => ['nullable', 'string', 'max:40'],
            'telefono_alternativo' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'vendedor_habitual_id' => ['nullable', 'exists:vendedores,id'],
            'notas' => ['nullable', 'string'],
        ]);
    }
}
