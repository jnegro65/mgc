@extends('layouts.app')

@section('title', 'Clientes y Oportunidades')
@section('header', 'Base Maestra de Clientes y Oportunidades')
@section('subheader', 'Clientes unificados (' . $clientes->count() . ' mostrados) · Identificación automática de renovaciones y oportunidades')

@section('content')
    <form method="GET" action="{{ route('clientes.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Buscar cliente</label>
                <input type="text" name="q" value="{{ $filtros['q'] ?? '' }}"
                       placeholder="Apellido, nombre, código, DNI/CUIT, teléfono o email..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Estado del Cliente</label>
                <select name="estado" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Todos los estados</option>
                    @foreach ($estados as $est)
                        <option value="{{ $est }}" @selected(($filtros['estado'] ?? '') === $est)>{{ $est }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Vendedor Habitual</label>
                <select name="vendedor_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Todos</option>
                    @foreach ($vendedores as $v)
                        <option value="{{ $v->id }}" @selected((string) ($filtros['vendedor_id'] ?? '') === (string) $v->id)>{{ $v->nick }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-3 flex items-center justify-between">
            <a href="{{ route('clientes.create') }}" class="text-xs font-semibold text-mgc-navy hover:underline">+ Nuevo Cliente</a>
            <div class="flex items-center gap-2">
                @if (array_filter($filtros))
                    <a href="{{ route('clientes.index') }}" class="px-3 py-1.5 rounded-lg text-xs text-slate-600 hover:bg-slate-100">Limpiar</a>
                @endif
                <button type="submit" class="px-4 py-1.5 rounded-lg bg-mgc-navy text-white text-xs font-semibold hover:bg-mgc-navy-light">Filtrar</button>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Cliente</th>
                        <th class="px-4 py-3 text-left">Contacto</th>
                        <th class="px-4 py-3 text-left">Estado</th>
                        <th class="px-3 py-3 text-center">Tot.</th>
                        <th class="px-3 py-3 text-center">Vig.</th>
                        <th class="px-3 py-3 text-center">Por Venc.</th>
                        <th class="px-4 py-3 text-right">Saldo ($)</th>
                        <th class="px-4 py-3 text-left">Vendedor</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($clientes as $c)
                        @php
                            $m = $c->metricas;
                            $badge = match($m['estado_cliente']) {
                                'Activo Vigente' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'Activo - Con Renovación Próxima' => 'bg-amber-100 text-amber-800 border-amber-200',
                                default => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3">
                                <a href="{{ route('clientes.show', $c) }}" class="font-bold text-mgc-navy hover:underline">
                                    {{ $c->nombre_unificado }}
                                </a>
                                <div class="text-xs text-slate-400">
                                    {{ $c->codigo }} {{ $c->dni_cuit ? '· DNI/CUIT: ' . $c->dni_cuit : '' }}
                                    {{ $m['ramos'] ? '· ' . $m['ramos'] : '' }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-medium text-slate-700">{{ $c->telefono_principal ?: 'Sin teléfono' }}</div>
                                <div class="text-slate-400">{{ $c->email ?: 'Sin email' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">{{ $m['estado_cliente'] }}</span>
                            </td>
                            <td class="px-3 py-3 text-center font-semibold">{{ $m['totales'] }}</td>
                            <td class="px-3 py-3 text-center text-emerald-700 font-semibold">{{ $m['vigentes'] }}</td>
                            <td class="px-3 py-3 text-center">
                                @if ($m['por_vencer'] > 0)
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{ $m['por_vencer'] }}</span>
                                @else
                                    <span class="text-slate-400">0</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-mono text-slate-700">$ {{ number_format($m['saldo_total'], 2, ',', '.') }}</td>
                            <td class="px-4 py-3 text-xs font-semibold text-slate-600">{{ $c->vendedorHabitual?->nick ?: '—' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                @if ($c->whatsapp_url)
                                    <a href="{{ $c->whatsapp_url }}" target="_blank"
                                       class="inline-flex px-2 py-1 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200">
                                        WA
                                    </a>
                                @endif
                                <a href="{{ route('clientes.show', $c) }}" class="inline-flex px-2 py-1 rounded text-xs font-semibold bg-mgc-navy/10 text-mgc-navy hover:bg-mgc-navy/20">
                                    Ficha
                                </a>
                                <a href="{{ route('clientes.edit', $c) }}" class="inline-flex px-2 py-1 rounded text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">
                                    Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-10 text-center text-slate-500">No se encontraron clientes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
