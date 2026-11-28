@extends('layouts.app')

@section('title', 'Auditoría de Datos Faltantes')
@section('header', 'Auditoría — Datos a Completar y Corregir')
@section('subheader', 'Detección automática en tiempo real de campos vacíos o inconsistencias de fecha (' . $polizas->count() . ' registros pendientes)')

@section('content')
    <form method="GET" action="{{ route('auditoria.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-wrap items-end gap-3">
        <div class="w-full sm:w-56">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tipo de dato faltante</label>
            <select name="tipo" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Todos los hallazgos</option>
                @foreach (['Falta Saldo', 'Falta Teléfono', 'Vigencia Hasta', 'Fecha Emisión', 'Falta Nro Póliza', 'Falta Ramo', 'Falta Vendedor'] as $t)
                    <option value="{{ $t }}" @selected(($filtros['tipo'] ?? '') === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-full sm:w-48">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Vendedor</label>
            <select name="vendedor_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Todos</option>
                @foreach ($vendedores as $v)
                    <option value="{{ $v->id }}" @selected((string) ($filtros['vendedor_id'] ?? '') === (string) $v->id)>{{ $v->nick }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="px-4 py-2 rounded-lg bg-mgc-navy text-white text-xs font-semibold hover:bg-mgc-navy-light">Filtrar</button>
            @if (array_filter($filtros))
                <a href="{{ route('auditoria.index') }}" class="px-3 py-2 rounded-lg text-xs text-slate-600 hover:bg-slate-100">Limpiar</a>
            @endif
        </div>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Origen / Póliza</th>
                        <th class="px-4 py-3 text-left">Cliente</th>
                        <th class="px-4 py-3 text-left">Teléfono</th>
                        <th class="px-4 py-3 text-right">Saldo</th>
                        <th class="px-4 py-3 text-left">Vendedor</th>
                        <th class="px-4 py-3 text-left">Situación</th>
                        <th class="px-4 py-3 text-left">Detalle a Completar / Corregir</th>
                        <th class="px-4 py-3 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($polizas as $p)
                        <tr class="hover:bg-amber-50/30">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-mgc-navy">{{ $p->nro_poliza ?: 'SIN NÚMERO' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->archivo_origen }} · {{ $p->ramo ?: 'SIN RAMO' }}</div>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-800">
                                <a href="{{ route('clientes.show', $p->cliente) }}" class="hover:underline">{{ $p->cliente->nombre_unificado }}</a>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if ($p->cliente->telefono_principal)
                                    <span class="text-slate-700">{{ $p->cliente->telefono_principal }}</span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 font-semibold">FALTA</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right text-xs font-mono">
                                @if ($p->saldo !== null)
                                    $ {{ number_format($p->saldo, 2, ',', '.') }}
                                @else
                                    <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-sans font-semibold">FALTA</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs font-semibold text-slate-600">{{ $p->vendedor?->nick ?: 'SIN ASIGNAR' }}</td>
                            <td class="px-4 py-3 text-xs font-semibold text-slate-700 whitespace-nowrap">{{ $p->situacion_actual }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($p->datos_faltantes as $falta)
                                        <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-medium bg-amber-100 text-amber-900 border border-amber-200">{{ $falta }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('polizas.edit', [$p, 'from' => 'auditoria']) }}"
                                   class="inline-flex px-3 py-1.5 rounded-lg bg-mgc-navy hover:bg-mgc-navy-light text-white text-xs font-semibold">
                                    Completar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-emerald-700 font-semibold">
                                ¡Excelente! No quedan datos faltantes ni inconsistencias pendientes.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
