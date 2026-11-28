@extends('layouts.app')

@section('title', 'Panel de Control')
@section('header', 'Panel de Control — Cartera de Seguros')
@section('subheader', 'Consolidación operativa en tiempo real · Fecha de referencia: ' . $fechaReferencia)

@section('content')
    {{-- 6 KPI Cards (Exact match to Resumen_Ejecutivo) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <a href="{{ route('polizas.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-mgc-navy/40 transition group">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pólizas Consolidadas</div>
            <div class="mt-2 text-2xl font-extrabold text-mgc-navy group-hover:text-mgc-navy-light">{{ $kpis['total_polizas'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $kpis['total_clientes'] }} clientes registrados</div>
        </a>

        <a href="{{ route('polizas.index', ['situacion' => 'Vigente al Día']) }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-emerald-400 transition">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700">Vigentes al Día</div>
            <div class="mt-2 text-2xl font-extrabold text-emerald-600">{{ $kpis['vigentes_al_dia'] }}</div>
            <div class="mt-1 text-xs text-slate-500">Cobertura normal activa</div>
        </a>

        <a href="{{ route('polizas.index', ['situacion' => 'Por Vencer (<=30d)']) }}" class="bg-white rounded-xl border border-amber-200 bg-amber-50/30 p-4 shadow-sm hover:border-amber-400 transition">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-800">Por Vencer (≤30 días)</div>
            <div class="mt-2 text-2xl font-extrabold text-amber-600">{{ $kpis['por_vencer'] }}</div>
            <div class="mt-1 text-xs text-amber-700 font-medium">Prioridad renovación</div>
        </a>

        <a href="{{ route('polizas.index', ['situacion' => '__VENCIDAS_ERROR__']) }}" class="bg-white rounded-xl border border-rose-200 bg-rose-50/30 p-4 shadow-sm hover:border-rose-400 transition">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-rose-800">Vencidas / Error Fecha</div>
            <div class="mt-2 text-2xl font-extrabold text-rose-600">{{ $kpis['vencidas_o_error'] }}</div>
            <div class="mt-1 text-xs text-rose-700">Requieren revisión</div>
        </a>

        <a href="{{ route('clientes.index', ['estado' => 'Sin Cobertura Vigente (Oportunidad)']) }}" class="bg-white rounded-xl border border-indigo-200 bg-indigo-50/30 p-4 shadow-sm hover:border-indigo-400 transition">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-indigo-800">Clientes Sin Cobertura</div>
            <div class="mt-2 text-2xl font-extrabold text-indigo-600">{{ $kpis['clientes_sin_cobertura'] }}</div>
            <div class="mt-1 text-xs text-indigo-700">Oportunidad comercial</div>
        </a>

        <div class="bg-mgc-navy rounded-xl border border-mgc-navy p-4 shadow-sm text-white">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-mgc-gold-light">Saldo Informado ($)</div>
            <div class="mt-2 text-xl font-extrabold text-white tracking-tight">
                $ {{ number_format($kpis['saldo_informado'], 2, ',', '.') }}
            </div>
            <a href="{{ route('auditoria.index') }}" class="mt-1 inline-block text-xs text-slate-300 hover:text-mgc-gold-light underline">
                {{ $kpis['auditoria_pendientes'] }} registros con datos a completar
            </a>
        </div>
    </div>

    {{-- Section 1: Estado Operativo de Pólizas --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-mgc-navy">1. Estado Operativo de Pólizas</h2>
                <p class="text-xs text-slate-500">Hacé clic en cualquier situación para ver y editar las pólizas filtradas.</p>
            </div>
            <a href="{{ route('polizas.index') }}" class="text-xs font-semibold text-mgc-navy hover:text-mgc-gold transition">Ver todas →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Situación Actual</th>
                        <th class="px-4 py-3 text-right">Cantidad</th>
                        <th class="px-4 py-3 text-left w-48">% Cartera</th>
                        <th class="px-5 py-3 text-left">Acción Sugerida para el Productor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($estadosOperativos as $estado)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3 whitespace-nowrap">
                                <a href="{{ route('polizas.index', ['situacion' => $estado['situacion']]) }}"
                                   class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $estado['badge'] }} hover:opacity-80">
                                    {{ $estado['situacion'] }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-slate-800">{{ $estado['cantidad'] }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full {{ $estado['bar'] }} rounded-full" style="width: {{ min($estado['porcentaje'], 100) }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-600 w-11 text-right">{{ number_format($estado['porcentaje'], 1, ',', '.') }}%</span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $estado['accion'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 font-bold text-mgc-navy border-t-2 border-slate-200">
                    <tr>
                        <td class="px-5 py-3">TOTAL PÓLIZAS</td>
                        <td class="px-4 py-3 text-right">{{ $kpis['total_polizas'] }}</td>
                        <td class="px-4 py-3 text-xs">100,0%</td>
                        <td class="px-5 py-3 text-xs font-normal text-slate-500">Registros consolidados activos e históricos</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Section 2 & 3 Grid: Producción por Vendedor + Distribución por Ramo --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-mgc-navy">2. Producción y Cartera por Vendedor (Nick)</h2>
                    <p class="text-xs text-slate-500">Resumen automático calculado desde las pólizas activas.</p>
                </div>
                <a href="{{ route('vendedores.index') }}" class="text-xs font-semibold text-mgc-navy hover:text-mgc-gold transition">Gestionar →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Vendedor (Nick)</th>
                            <th class="px-3 py-3 text-right">Total</th>
                            <th class="px-3 py-3 text-right">Vigentes Activas</th>
                            <th class="px-3 py-3 text-right">Por Vencer (≤30d)</th>
                            <th class="px-5 py-3 text-right">Saldo Informado ($)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @php
                            $sumTotal = 0; $sumVig = 0; $sumPorVencer = 0; $sumSaldo = 0;
                        @endphp
                        @foreach ($resumenVendedores as $item)
                            @php
                                $v = $item['vendedor'];
                                $m = $item['metricas'];
                                $sumTotal += $m['totales'];
                                $sumVig += $m['vigentes_activas'];
                                $sumPorVencer += $m['por_vencer'];
                                $sumSaldo += $m['saldo_total'];
                            @endphp
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-5 py-2.5 font-semibold text-mgc-navy">
                                    <a href="{{ route('polizas.index', ['vendedor_id' => $v->id]) }}" class="hover:underline">
                                        {{ $v->nick }}
                                    </a>
                                    @if ($v->nombre_completo)
                                        <span class="block text-xs font-normal text-slate-500">{{ $v->nombre_completo }}</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 text-right font-semibold">{{ $m['totales'] }}</td>
                                <td class="px-3 py-2.5 text-right text-emerald-700 font-medium">{{ $m['vigentes_activas'] }}</td>
                                <td class="px-3 py-2.5 text-right">
                                    @if ($m['por_vencer'] > 0)
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">{{ $m['por_vencer'] }}</span>
                                    @else
                                        <span class="text-slate-400">0</span>
                                    @endif
                                </td>
                                <td class="px-5 py-2.5 text-right font-mono text-slate-700">$ {{ number_format($m['saldo_total'], 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 font-bold text-mgc-navy border-t-2 border-slate-200">
                        <tr>
                            <td class="px-5 py-3">TOTAL</td>
                            <td class="px-3 py-3 text-right">{{ $sumTotal }}</td>
                            <td class="px-3 py-3 text-right">{{ $sumVig }}</td>
                            <td class="px-3 py-3 text-right">{{ $sumPorVencer }}</td>
                            <td class="px-5 py-3 text-right font-mono">$ {{ number_format($sumSaldo, 2, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Distribución por Ramo --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="text-base font-bold text-mgc-navy">3. Cartera por Ramo</h2>
                <p class="text-xs text-slate-500">Distribución actual de pólizas.</p>
            </div>
            <div class="p-5 space-y-4 flex-1">
                @foreach ($resumenRamos as $r)
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1">
                            <a href="{{ route('polizas.index', ['ramo' => $r['ramo'] === 'Sin Ramo' ? '__SIN_RAMO__' : $r['ramo']]) }}"
                               class="font-medium text-slate-700 hover:text-mgc-navy hover:underline truncate">
                                {{ $r['ramo'] }}
                            </a>
                            <span class="text-xs font-bold text-mgc-navy ml-2">{{ $r['cantidad'] }} ({{ number_format($r['porcentaje'], 1, ',', '.') }}%)</span>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-mgc-gold rounded-full" style="width: {{ min($r['porcentaje'], 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 text-xs text-slate-500 flex items-center justify-between">
                <span>Datos incompletos detectados:</span>
                <a href="{{ route('auditoria.index') }}" class="font-bold text-amber-700 hover:underline">{{ $kpis['auditoria_pendientes'] }} pólizas →</a>
            </div>
        </div>
    </div>

    {{-- Section 4: Alertas Inmediatas (Por Vencer / Vencidas / Error Fecha) --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-mgc-navy">4. Atención Prioritaria — Vencimientos y Renovaciones</h2>
                <p class="text-xs text-slate-500">Las 10 pólizas más urgentes (vencidas, con error de fecha o por vencer en ≤30 días).</p>
            </div>
            <a href="{{ route('recordatorios.index') }}" class="text-xs font-semibold text-mgc-navy hover:text-mgc-gold transition">Ir a Recordatorios →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Póliza</th>
                        <th class="px-4 py-3 text-left">Cliente</th>
                        <th class="px-4 py-3 text-left">Ramo</th>
                        <th class="px-4 py-3 text-left">Vigencia Hasta</th>
                        <th class="px-4 py-3 text-center">Días</th>
                        <th class="px-4 py-3 text-left">Situación</th>
                        <th class="px-4 py-3 text-left">Vendedor</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($proximosVencimientos as $p)
                        @php
                            $sit = $p->situacion_actual;
                            $badge = match($sit) {
                                'Por Vencer (<=30d)' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'Vencida' => 'bg-rose-100 text-rose-800 border-rose-200',
                                'Error en Fechas' => 'bg-purple-100 text-purple-800 border-purple-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-2.5 whitespace-nowrap">
                                <div class="font-semibold text-mgc-navy">{{ $p->nro_poliza ?: 'SIN NRO' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->codigo }}</div>
                            </td>
                            <td class="px-4 py-2.5">
                                <a href="{{ route('clientes.show', $p->cliente) }}" class="font-medium text-slate-800 hover:text-mgc-navy hover:underline">
                                    {{ $p->cliente->nombre_unificado }}
                                </a>
                                <div class="text-xs text-slate-500">{{ $p->cliente->telefono_principal ?: 'Sin teléfono' }}</div>
                            </td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $p->ramo ?: 'Sin ramo' }}</td>
                            <td class="px-4 py-2.5 whitespace-nowrap font-medium text-slate-700">{{ $p->vigencia_hasta?->format('d/m/Y') ?: '—' }}</td>
                            <td class="px-4 py-2.5 text-center font-bold {{ ($p->dias_para_vencer ?? 0) < 0 ? 'text-rose-600' : 'text-amber-600' }}">
                                {{ $p->dias_para_vencer !== null ? $p->dias_para_vencer . 'd' : '—' }}
                            </td>
                            <td class="px-4 py-2.5 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">{{ $sit }}</span>
                            </td>
                            <td class="px-4 py-2.5 text-xs font-semibold text-slate-600">{{ $p->vendedor?->nick ?: 'SIN ASIGNAR' }}</td>
                            <td class="px-4 py-2.5 text-right whitespace-nowrap space-x-1">
                                @if ($p->cliente->whatsapp_url)
                                    <a href="{{ $p->cliente->whatsapp_url }}?text={{ urlencode('Hola ' . $p->cliente->nombre . ', te escribimos de Marcelo G. Chuchuy Seguros por tu póliza ' . ($p->nro_poliza ?: $p->codigo) . ' (' . ($p->ramo ?: 'Seguro') . ') con vencimiento ' . ($p->vigencia_hasta?->format('d/m/Y') ?: '') . '.') }}"
                                       target="_blank"
                                       class="inline-flex items-center px-2 py-1 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200">
                                        WhatsApp
                                    </a>
                                @endif
                                <a href="{{ route('polizas.edit', $p) }}" class="inline-flex items-center px-2 py-1 rounded text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">
                                    Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-slate-500">No hay pólizas vencidas ni por vencer en los próximos 30 días.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
