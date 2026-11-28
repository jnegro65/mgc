@extends('layouts.app')

@section('title', 'Recordatorios y Alertas')
@section('header', 'Centro de Recordatorios y Oportunidades')
@section('subheader', 'Base preparada para Etapa 2 (envío automático por Email y WhatsApp) + gestión manual inmediata')

@section('content')
    <div class="rounded-xl bg-mgc-navy text-white p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-mgc-gold/20 text-mgc-gold-light text-xs font-semibold border border-mgc-gold/40 mb-2">
                Etapa 2 · Automatización Preparada
            </div>
            <h2 class="text-base font-bold">Módulo listo para conectar envíos automáticos (WhatsApp / Email)</h2>
            <p class="text-xs text-slate-300 mt-1">
                La base de datos ya cuenta con la tabla <code class="text-mgc-gold-light">recordatorios</code> y preferencia WhatsApp por cliente.
                Mientras tanto, podés enviar mensajes manuales en 1 clic o agendar recordatorios abajo.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Vencimientos listos para contactar --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-sm font-bold text-mgc-navy">Vencimientos para Contactar ({{ $alertasVencimiento->count() }})</h3>
                <p class="text-xs text-slate-500">Pólizas vencidas o por vencer en ≤30 días.</p>
            </div>
            <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto">
                @forelse ($alertasVencimiento as $p)
                    <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50">
                        <div class="min-w-0">
                            <div class="font-semibold text-sm text-slate-800 truncate">{{ $p->cliente->nombre_unificado }}</div>
                            <div class="text-xs text-slate-500">
                                Póliza {{ $p->nro_poliza ?: $p->codigo }} · {{ $p->ramo ?: 'Seguro' }} · Vence {{ $p->vigencia_hasta?->format('d/m/Y') }}
                                (<strong class="{{ ($p->dias_para_vencer ?? 0) < 0 ? 'text-rose-600' : 'text-amber-600' }}">{{ $p->dias_para_vencer }}d</strong>)
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            @if ($p->cliente->whatsapp_url)
                                <a href="{{ $p->cliente->whatsapp_url }}?text={{ urlencode('Hola ' . $p->cliente->nombre . ', soy Marcelo G. Chuchuy (Asesor de Seguros). Te aviso que tu póliza ' . ($p->nro_poliza ?: $p->codigo) . ' de ' . ($p->ramo ?: 'tu seguro') . ' vence el ' . ($p->vigencia_hasta?->format('d/m/Y') ?: '') . '. ¿Querés que gestionemos la renovación?') }}"
                                   target="_blank"
                                   class="px-2.5 py-1 rounded text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white">
                                    WhatsApp
                                </a>
                            @else
                                <a href="{{ route('clientes.edit', $p->cliente) }}" class="px-2.5 py-1 rounded text-xs font-semibold bg-amber-100 text-amber-800">
                                    + Tel
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-slate-500">Sin vencimientos pendientes.</div>
                @endforelse
            </div>
        </div>

        {{-- Clientes Sin Cobertura (Oportunidades) --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-sm font-bold text-mgc-navy">Clientes Sin Cobertura — Oportunidades ({{ $oportunidades->count() }})</h3>
                <p class="text-xs text-slate-500">Clientes con pólizas vencidas o anuladas sin cobertura activa.</p>
            </div>
            <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto">
                @forelse ($oportunidades as $c)
                    <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50">
                        <div class="min-w-0">
                            <a href="{{ route('clientes.show', $c) }}" class="font-semibold text-sm text-mgc-navy hover:underline truncate block">{{ $c->nombre_unificado }}</a>
                            <div class="text-xs text-slate-500">
                                {{ $c->telefono_principal ?: 'Sin teléfono' }} · Vendedor: {{ $c->vendedorHabitual?->nick ?: '—' }}
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            @if ($c->whatsapp_url)
                                <a href="{{ $c->whatsapp_url }}?text={{ urlencode('Hola ' . $c->nombre . ', te escribimos de Marcelo G. Chuchuy Seguros. Vimos que actualmente no contás con cobertura vigente con nosotros, ¿te gustaría recibir una cotización actualizada?') }}"
                                   target="_blank"
                                   class="px-2.5 py-1 rounded text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white">
                                    Recotizar WA
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-slate-500">Todos los clientes tienen cobertura vigente.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Agenda de Recordatorios Programados --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <form method="POST" action="{{ route('recordatorios.store') }}" class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-4">
            @csrf
            <h3 class="text-sm font-bold text-mgc-navy">Programar Recordatorio</h3>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Cliente *</label>
                <select name="cliente_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">— Seleccionar —</option>
                    @foreach ($clientes as $c)
                        <option value="{{ $c->id }}">{{ $c->nombre_unificado }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tipo</label>
                    <select name="tipo" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="renovacion">Renovación</option>
                        <option value="vencida">Póliza Vencida</option>
                        <option value="oportunidad">Oportunidad</option>
                        <option value="cobranza">Cobranza</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Canal</label>
                    <select name="canal" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="whatsapp">WhatsApp</option>
                        <option value="email">Email</option>
                        <option value="llamada">Llamada</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Fecha Programada</label>
                <input type="datetime-local" name="fecha_programada" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Mensaje / Nota</label>
                <textarea name="mensaje" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Detalle del recordatorio..."></textarea>
            </div>
            <button type="submit" class="w-full py-2 rounded-lg bg-mgc-navy hover:bg-mgc-navy-light text-white text-sm font-semibold">
                Guardar Recordatorio
            </button>
        </form>

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-sm font-bold text-mgc-navy">Recordatorios Programados ({{ $recordatorios->count() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Cliente</th>
                            <th class="px-4 py-2.5 text-left">Tipo / Canal</th>
                            <th class="px-4 py-2.5 text-left">Fecha</th>
                            <th class="px-4 py-2.5 text-left">Estado</th>
                            <th class="px-4 py-2.5 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recordatorios as $rec)
                            <tr>
                                <td class="px-4 py-2.5">
                                    <div class="font-semibold text-slate-800">{{ $rec->cliente->nombre_unificado }}</div>
                                    <div class="text-xs text-slate-500">{{ $rec->mensaje ?: '—' }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-xs uppercase font-semibold text-slate-600">{{ $rec->tipo }} · {{ $rec->canal }}</td>
                                <td class="px-4 py-2.5 text-xs">{{ $rec->fecha_programada?->format('d/m/Y H:i') ?: 'Sin fecha' }}</td>
                                <td class="px-4 py-2.5">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $rec->estado === 'enviado' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ ucfirst($rec->estado) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right whitespace-nowrap space-x-1">
                                    @if ($rec->estado !== 'enviado')
                                        <form method="POST" action="{{ route('recordatorios.enviado', $rec) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-semibold text-emerald-700 hover:underline">Marcar enviado</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('recordatorios.destroy', $rec) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Borrar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-500">Todavía no hay recordatorios programados manualmente.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
