<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Poliza;
use App\Models\Vendedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PolizaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Poliza::with(['cliente', 'vendedor']);

        if ($request->filled('vendedor_id')) {
            $query->where('vendedor_id', $request->integer('vendedor_id'));
        }

        if ($request->filled('ramo')) {
            if ($request->string('ramo')->toString() === '__SIN_RAMO__') {
                $query->whereNull('ramo');
            } else {
                $query->where('ramo', $request->string('ramo')->toString());
            }
        }

        if ($request->filled('estado_origen')) {
            $query->where('estado_origen', $request->string('estado_origen')->toString());
        }

        if ($request->filled('q')) {
            $q = trim($request->string('q')->toString());
            $query->where(function ($sub) use ($q) {
                $sub->where('codigo', 'like', "%{$q}%")
                    ->orWhere('nro_poliza', 'like', "%{$q}%")
                    ->orWhere('patente_vehiculo', 'like', "%{$q}%")
                    ->orWhere('compania_aseguradora', 'like', "%{$q}%")
                    ->orWhereHas('cliente', function ($c) use ($q) {
                        $c->where('apellido', 'like', "%{$q}%")
                            ->orWhere('nombre', 'like', "%{$q}%")
                            ->orWhere('telefono_principal', 'like', "%{$q}%")
                            ->orWhere('dni_cuit', 'like', "%{$q}%");
                    });
            });
        }

        $polizas = $query->orderBy('vigencia_hasta')->orderBy('id', 'desc')->get();

        if ($request->filled('situacion')) {
            $sit = $request->string('situacion')->toString();
            if ($sit === '__VENCIDAS_ERROR__') {
                $polizas = $polizas->filter(fn ($p) => in_array($p->situacion_actual, [
                    Poliza::SITUACION_VENCIDA,
                    Poliza::SITUACION_ERROR_FECHAS,
                ], true))->values();
            } else {
                $polizas = $polizas->filter(fn ($p) => $p->situacion_actual === $sit)->values();
            }
        }

        $vendedores = Vendedor::orderBy('nick')->get();
        $ramos = Poliza::query()->whereNotNull('ramo')->distinct()->orderBy('ramo')->pluck('ramo');

        return view('polizas.index', [
            'polizas' => $polizas,
            'vendedores' => $vendedores,
            'ramos' => $ramos,
            'situaciones' => [
                Poliza::SITUACION_VIGENTE,
                Poliza::SITUACION_POR_VENCER,
                Poliza::SITUACION_VENCIDA,
                Poliza::SITUACION_ERROR_FECHAS,
                Poliza::SITUACION_REVISAR_FECHA,
                Poliza::SITUACION_ANULADA,
            ],
            'filtros' => $request->only(['q', 'situacion', 'vendedor_id', 'ramo', 'estado_origen']),
        ]);
    }

    public function create(Request $request): View
    {
        $poliza = new Poliza([
            'codigo' => Poliza::generarCodigo(),
            'cliente_id' => $request->integer('cliente_id') ?: null,
            'estado_origen' => 'Vigente',
            'archivo_origen' => 'CARGA_MANUAL',
            'fecha_emision' => now()->toDateString(),
            'vigencia_desde' => now()->toDateString(),
            'vigencia_hasta' => now()->addYear()->toDateString(),
        ]);

        // Optional: prefill from renewal
        if ($request->filled('renovar_de')) {
            $origen = Poliza::find($request->integer('renovar_de'));
            if ($origen) {
                $nuevaDesde = $origen->vigencia_hasta ? $origen->vigencia_hasta->copy() : now();
                $poliza->fill([
                    'cliente_id' => $origen->cliente_id,
                    'vendedor_id' => $origen->vendedor_id,
                    'ramo' => $origen->ramo,
                    'patente_vehiculo' => $origen->patente_vehiculo,
                    'compania_aseguradora' => $origen->compania_aseguradora,
                    'modalidad_pago' => $origen->modalidad_pago,
                    'vigencia_desde' => $nuevaDesde->toDateString(),
                    'vigencia_hasta' => $nuevaDesde->copy()->addYear()->toDateString(),
                    'observaciones' => "Renovación de póliza {$origen->codigo} (Nro: " . ($origen->nro_poliza ?: 'S/N') . ")",
                ]);
            }
        }

        return view('polizas.form', [
            'poliza' => $poliza,
            'clientes' => Cliente::orderBy('apellido')->orderBy('nombre')->get(),
            'vendedores' => Vendedor::orderBy('nick')->get(),
            'ramos' => Poliza::RAMOS_SUGERIDOS,
            'modalidades' => Poliza::MODALIDADES_PAGO,
            'esEdicion' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePoliza($request);
        $data['codigo'] = ! empty($data['codigo']) ? $data['codigo'] : Poliza::generarCodigo();
        $data['archivo_origen'] = ! empty($data['archivo_origen']) ? $data['archivo_origen'] : 'CARGA_MANUAL';

        $poliza = Poliza::create($data);

        if ($request->filled('telefono_cliente')) {
            $poliza->cliente?->update(['telefono_principal' => trim($request->string('telefono_cliente')->toString())]);
        }

        return redirect()
            ->route('polizas.index')
            ->with('success', "Póliza {$poliza->codigo} creada correctamente.");
    }

    public function edit(Poliza $poliza): View
    {
        $poliza->load(['cliente', 'vendedor']);

        return view('polizas.form', [
            'poliza' => $poliza,
            'clientes' => Cliente::orderBy('apellido')->orderBy('nombre')->get(),
            'vendedores' => Vendedor::orderBy('nick')->get(),
            'ramos' => Poliza::RAMOS_SUGERIDOS,
            'modalidades' => Poliza::MODALIDADES_PAGO,
            'esEdicion' => true,
        ]);
    }

    public function update(Request $request, Poliza $poliza): RedirectResponse
    {
        $data = $this->validatePoliza($request, $poliza->id);
        $poliza->update($data);

        if ($request->has('telefono_cliente')) {
            $tel = trim((string) $request->input('telefono_cliente'));
            if ($tel !== '') {
                $poliza->cliente?->update(['telefono_principal' => $tel]);
            }
        }

        $redirectTo = $request->input('redirect_to') === 'auditoria'
            ? route('auditoria.index')
            : route('polizas.index');

        return redirect($redirectTo)
            ->with('success', "Póliza {$poliza->codigo} actualizada correctamente.");
    }

    public function destroy(Poliza $poliza): RedirectResponse
    {
        $codigo = $poliza->codigo;
        $poliza->delete();

        return redirect()
            ->route('polizas.index')
            ->with('success', "Póliza {$codigo} eliminada.");
    }

    private function validatePoliza(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'codigo' => ['nullable', 'string', 'max:20', 'unique:polizas,codigo,' . ($ignoreId ?? 'NULL')],
            'cliente_id' => ['required', 'exists:clientes,id'],
            'vendedor_id' => ['nullable', 'exists:vendedores,id'],
            'archivo_origen' => ['nullable', 'string', 'max:60'],
            'fecha_emision' => ['nullable', 'date'],
            'ramo' => ['nullable', 'string', 'max:80'],
            'nro_poliza' => ['nullable', 'string', 'max:60'],
            'vigencia_desde' => ['nullable', 'date'],
            'vigencia_hasta' => ['nullable', 'date'],
            'saldo' => ['nullable', 'numeric'],
            'estado_origen' => ['required', 'in:Vigente,Anulado'],
            'patente_vehiculo' => ['nullable', 'string', 'max:30'],
            'compania_aseguradora' => ['nullable', 'string', 'max:100'],
            'modalidad_pago' => ['nullable', 'string', 'max:60'],
            'observaciones' => ['nullable', 'string'],
        ]);
    }
}
