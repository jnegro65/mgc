@extends('layouts.app')

@section('title', 'Pólizas Consolidadas')
@section('header', 'Maestro de Pólizas Consolidadas')
@section('subheader', 'Automotores, Motos, Accidentes Personales y otros ramos · ' . $polizas->count() . ' pólizas mostradas')

@section('content')
    {{-- Filtros --}}
    <form method="GET" action="{{ route('polizas.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Buscar</label>
                <input type="text" name="q" value="{{ $filtros['q'] ?? '' }}"
                       placeholder="Nro póliza, cliente, teléfono, patente, compañía..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-mgc-navy focus:ring-1 focus:ring-mgc-navy outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Situación Actual</label>
                <select name="situacion" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Todas las situaciones</option>
                    <option value="__VENCIDAS_ERROR__" @selected(($filtros['situacion'] ?? '') === '__VENCIDAS_ERROR__')>Vencidas + Error en Fechas</option>
                    @foreach ($situaciones as $sit)
                        <option value="{{ $sit }}" @selected(($filtros['situacion'] ?? '') === $sit)>{{ $sit }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Vendedor</label>
                <select name="vendedor_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Todos los vendedores</option>
                    @foreach ($vendedores as $v)
                        <option value="{{ $v->id }}" @selected((string) ($filtros['vendedor_id'] ?? '') === (string) $v->id)>{{ $v->nick }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Ramo</label>
                <select name="ramo" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Todos los ramos</option>
                    <option value="__SIN_RAMO__" @selected(($filtros['ramo'] ?? '') === '__SIN_RAMO__')>Sin Ramo</option>
                    @foreach ($ramos as $ramo)
                        <option value="{{ $ramo }}" @selected(($filtros['ramo'] ?? '') === $ramo)>{{ $ramo }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3 flex items-center justify-between gap-2">
            <div class="text-xs text-slate-500">
                Mostrando <strong class="text-mgc-navy">{{ $polizas->count() }}</strong> pólizas · Saldo filtrado:
                <strong class="text-mgc-navy">$ {{ number_format($polizas->sum(fn($p) => (float)($p->saldo ?? 0)), 2, ',', '.') }}</strong>
            </div>
            <div class="flex items-center gap-2">
                @if (array_filter($filtros))
                    <a href="{{ route('polizas.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100">Limpiar</a>
                @endif
                <button type="submit" class="px-4 py-1.5 rounded-lg bg-mgc-navy text-white text-xs font-semibold hover:bg-mgc-navy-light transition">
                    Filtrar
                </button>
            </div>
        </div>
    </form>

    {{-- Tabla de Pólizas --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">ID / Nro Póliza</th>
                        <th class="px-4 py-3 text-left">Cliente</th>
                        <th class="px-4 py-3 text-left">Ramo / Vehículo</th>
                        <th class="px-4 py-3 text-left">Vigencia</th>
                        <th class="px-4 py-3 text-center">Días</th>
                        <th class="px-4 py-3 text-left">Situación</th>
                        <th class="px-4 py-3 text-right">Saldo ($)</th>
                        <th class="px-4 py-3 text-left">Vendedor</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($polizas as $p)
                        @php
                            $sit = $p->situacion_actual;
                            $badge = match($sit) {
                                'Vigente al Día' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'Por Vencer (<=30d)' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'Vencida' => 'bg-rose-100 text-rose-800 border-rose-200',
                                'Error en Fechas' => 'bg-purple-100 text-purple-800 border-purple-200',
                                'Revisar Fecha' => 'bg-orange-100 text-orange-800 border-orange-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-mgc-navy">{{ $p->nro_poliza ?: 'SIN NRO' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->codigo }} · {{ $p->archivo_origen }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('clientes.show', $p->cliente) }}" class="font-semibold text-slate-800 hover:text-mgc-navy hover:underline">
                                    {{ $p->cliente->nombre_unificado }}
                                </a>
                                <div class="text-xs text-slate-500">
                                    {{ $p->cliente->telefono_principal ?: 'Sin teléfono' }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-700">{{ $p->ramo ?: 'Sin ramo' }}</div>
                                <div class="text-xs text-slate-400">
                                    {{ $p->patente_vehiculo ? 'Pat: ' . $p->patente_vehiculo : '' }}
                                    {{ $p->compania_aseguradora ? ' · ' . $p->compania_aseguradora : '' }}
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">
                                <div>Desde: <strong>{{ $p->vigencia_desde?->format('d/m/Y') ?: '—' }}</strong></div>
                                <div>Hasta: <strong>{{ $p->vigencia_hasta?->format('d/m/Y') ?: '—' }}</strong></div>
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap font-bold text-xs {{ ($p->dias_para_vencer ?? 1) < 0 ? 'text-rose-600' : (($p->dias_para_vencer ?? 99) <= 30 ? 'text-amber-600' : 'text-emerald-700') }}">
                                {{ $p->dias_para_vencer !== null ? $p->dias_para_vencer . 'd' : '—' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">{{ $sit }}</span>
                                @if ($p->tiene_inconsistencias)
                                    <div class="text-[10px] text-amber-700 mt-0.5 max-w-[180px] truncate" title="{{ implode(' | ', $p->datos_faltantes) }}">
                                        ⚠ {{ implode(' · ', $p->datos_faltantes) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap font-mono text-slate-700">
                                {{ $p->saldo !== null ? '$ ' . number_format($p->saldo, 2, ',', '.') : '—' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs font-semibold text-slate-600">
                                {{ $p->vendedor?->nick ?: 'SIN ASIGNAR' }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('polizas.create', ['renovar_de' => $p->id]) }}"
                                   title="Crear renovación a partir de esta póliza"
                                   class="inline-flex px-2 py-1 rounded text-xs font-semibold bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200">
                                    Renovar
                                </a>
                                <a href="{{ route('polizas.edit', $p) }}"
                                   class="inline-flex px-2 py-1 rounded text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('polizas.destroy', $p) }}" class="inline" onsubmit="return confirm('¿Eliminar la póliza {{ $p->codigo }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex px-2 py-1 rounded text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100">
                                        Borrar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-10 text-center text-slate-500">No se encontraron pólizas con los filtros seleccionados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
