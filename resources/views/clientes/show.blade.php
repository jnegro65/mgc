@extends('layouts.app')

@section('title', $cliente->nombre_unificado)
@section('header', $cliente->nombre_unificado)
@section('subheader', 'Ficha de Cliente · ' . $cliente->codigo . ' · ' . $metricas['estado_cliente'])

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Datos del Cliente --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold text-mgc-navy uppercase tracking-wide">Datos de Contacto</h2>
                <a href="{{ route('clientes.edit', $cliente) }}" class="text-xs font-semibold text-mgc-navy hover:underline">Editar datos</a>
            </div>
            <dl class="space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <dt class="text-slate-500">Código</dt>
                    <dd class="font-semibold text-mgc-navy">{{ $cliente->codigo }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">DNI / CUIT</dt>
                    <dd class="font-medium">{{ $cliente->dni_cuit ?: 'Sin completar' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Teléfono Principal</dt>
                    <dd class="font-medium">{{ $cliente->telefono_principal ?: 'Sin completar' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Teléfono Alternativo</dt>
                    <dd class="font-medium">{{ $cliente->telefono_alternativo ?: '—' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Email</dt>
                    <dd class="font-medium">{{ $cliente->email ?: 'Sin completar' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Vendedor Habitual</dt>
                    <dd class="font-semibold">{{ $cliente->vendedorHabitual?->nick ?: 'Sin asignar' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Recordatorios WA</dt>
                    <dd class="font-medium">{{ $cliente->whatsapp_opt_in ? 'Habilitado' : 'Deshabilitado' }}</dd>
                </div>
            </dl>
            @if ($cliente->notas)
                <div class="pt-3 border-t border-slate-100">
                    <div class="text-xs font-semibold text-slate-500 mb-1">Notas</div>
                    <p class="text-sm text-slate-700 whitespace-pre-line">{{ $cliente->notas }}</p>
                </div>
            @endif
            <div class="pt-3 border-t border-slate-100 flex flex-wrap gap-2">
                @if ($cliente->whatsapp_url)
                    <a href="{{ $cliente->whatsapp_url }}" target="_blank"
                       class="flex-1 text-center px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                        Abrir WhatsApp
                    </a>
                @endif
                @if ($cliente->email)
                    <a href="mailto:{{ $cliente->email }}"
                       class="flex-1 text-center px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold">
                        Enviar Email
                    </a>
                @endif
                <a href="{{ route('polizas.create', ['cliente_id' => $cliente->id]) }}"
                   class="w-full text-center px-3 py-2 rounded-lg bg-mgc-navy hover:bg-mgc-navy-light text-white text-xs font-semibold">
                    + Nueva Póliza para este Cliente
                </a>
            </div>
        </div>

        {{-- Pólizas del Cliente --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="bg-white rounded-xl border border-slate-200 p-3.5">
                    <div class="text-[11px] font-semibold uppercase text-slate-500">Total Pólizas</div>
                    <div class="mt-1 text-xl font-bold text-mgc-navy">{{ $metricas['totales'] }}</div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-3.5">
                    <div class="text-[11px] font-semibold uppercase text-emerald-700">Vigentes</div>
                    <div class="mt-1 text-xl font-bold text-emerald-600">{{ $metricas['vigentes'] }}</div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-3.5">
                    <div class="text-[11px] font-semibold uppercase text-amber-700">Por Vencer</div>
                    <div class="mt-1 text-xl font-bold text-amber-600">{{ $metricas['por_vencer'] }}</div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-3.5">
                    <div class="text-[11px] font-semibold uppercase text-slate-500">Saldo Total</div>
                    <div class="mt-1 text-lg font-bold text-mgc-navy">$ {{ number_format($metricas['saldo_total'], 2, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-mgc-navy">Pólizas Asociadas</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-2.5 text-left">Póliza</th>
                                <th class="px-4 py-2.5 text-left">Ramo</th>
                                <th class="px-4 py-2.5 text-left">Vigencia</th>
                                <th class="px-4 py-2.5 text-left">Situación</th>
                                <th class="px-4 py-2.5 text-right">Saldo ($)</th>
                                <th class="px-4 py-2.5 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($cliente->polizas as $p)
                                <tr>
                                    <td class="px-4 py-2.5">
                                        <div class="font-semibold text-mgc-navy">{{ $p->nro_poliza ?: 'SIN NRO' }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $p->codigo }} · {{ $p->vendedor?->nick ?: 'SIN ASIGNAR' }}</div>
                                    </td>
                                    <td class="px-4 py-2.5">{{ $p->ramo ?: 'Sin ramo' }}</td>
                                    <td class="px-4 py-2.5 text-xs">
                                        {{ $p->vigencia_desde?->format('d/m/Y') ?: '—' }} → {{ $p->vigencia_hasta?->format('d/m/Y') ?: '—' }}
                                    </td>
                                    <td class="px-4 py-2.5 text-xs font-semibold">{{ $p->situacion_actual }}</td>
                                    <td class="px-4 py-2.5 text-right font-mono">{{ $p->saldo !== null ? '$ ' . number_format($p->saldo, 2, ',', '.') : '—' }}</td>
                                    <td class="px-4 py-2.5 text-right whitespace-nowrap space-x-1">
                                        <a href="{{ route('polizas.create', ['renovar_de' => $p->id]) }}" class="text-xs font-semibold text-amber-700 hover:underline">Renovar</a>
                                        <a href="{{ route('polizas.edit', $p) }}" class="text-xs font-semibold text-mgc-navy hover:underline">Editar</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-slate-500">Este cliente no tiene pólizas cargadas aún.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
