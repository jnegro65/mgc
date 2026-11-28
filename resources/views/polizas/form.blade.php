@extends('layouts.app')

@section('title', $esEdicion ? 'Editar Póliza ' . $poliza->codigo : 'Nueva Póliza')
@section('header', $esEdicion ? 'Editar Póliza — ' . $poliza->codigo : 'Registrar Nueva Póliza')
@section('subheader', 'Completá o actualizá los datos operativos, fechas de vigencia y saldo.')

@section('content')
    <div class="max-w-4xl">
        @if ($esEdicion && $poliza->tiene_inconsistencias)
            <div class="mb-4 rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                <div class="font-bold mb-1">Datos pendientes detectados en Auditoría:</div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($poliza->datos_faltantes as $falta)
                        <li>{{ $falta }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $esEdicion ? route('polizas.update', $poliza) : route('polizas.store') }}"
              class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-6">
            @csrf
            @if ($esEdicion)
                @method('PUT')
            @endif
            <input type="hidden" name="redirect_to" value="{{ request('from') }}">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Código Interno</label>
                    <input type="text" name="codigo" value="{{ old('codigo', $poliza->codigo) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nro. de Póliza</label>
                    <input type="text" name="nro_poliza" value="{{ old('nro_poliza', $poliza->nro_poliza) }}"
                           placeholder="Ej: 659104"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Estado Origen *</label>
                    <select name="estado_origen" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="Vigente" @selected(old('estado_origen', $poliza->estado_origen) === 'Vigente')>Vigente</option>
                        <option value="Anulado" @selected(old('estado_origen', $poliza->estado_origen) === 'Anulado')>Anulado</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Cliente *</label>
                    <select name="cliente_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">— Seleccionar cliente —</option>
                        @foreach ($clientes as $c)
                            <option value="{{ $c->id }}" @selected((string) old('cliente_id', $poliza->cliente_id) === (string) $c->id)>
                                {{ $c->nombre_unificado }} ({{ $c->codigo }})
                            </option>
                        @endforeach
                    </select>
                    <a href="{{ route('clientes.create') }}" class="inline-block mt-1 text-xs text-mgc-navy hover:underline">+ Crear cliente nuevo</a>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Vendedor (Nick)</label>
                    <select name="vendedor_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">— Sin asignar —</option>
                        @foreach ($vendedores as $v)
                            <option value="{{ $v->id }}" @selected((string) old('vendedor_id', $poliza->vendedor_id) === (string) $v->id)>
                                {{ $v->nick }}{{ $v->nombre_completo ? ' — ' . $v->nombre_completo : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if ($esEdicion && $poliza->cliente)
                <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Teléfono Principal del Cliente (edición rápida)</label>
                    <input type="text" name="telefono_cliente" value="{{ old('telefono_cliente', $poliza->cliente->telefono_principal) }}"
                           placeholder="Ej: 3875521192"
                           class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Fecha de Emisión</label>
                    <input type="date" name="fecha_emision" value="{{ old('fecha_emision', $poliza->fecha_emision?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Vigencia Desde</label>
                    <input type="date" name="vigencia_desde" value="{{ old('vigencia_desde', $poliza->vigencia_desde?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Vigencia Hasta</label>
                    <input type="date" name="vigencia_hasta" value="{{ old('vigencia_hasta', $poliza->vigencia_hasta?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ramo</label>
                    <input type="text" list="ramos-list" name="ramo" value="{{ old('ramo', $poliza->ramo) }}"
                           placeholder="Ej: Automotores, Motos..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <datalist id="ramos-list">
                        @foreach ($ramos as $r)
                            <option value="{{ $r }}">
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Saldo ($)</label>
                    <input type="number" step="0.01" name="saldo" value="{{ old('saldo', $poliza->saldo) }}"
                           placeholder="0.00"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Modalidad de Pago</label>
                    <input type="text" list="modalidades-list" name="modalidad_pago" value="{{ old('modalidad_pago', $poliza->modalidad_pago) }}"
                           placeholder="Mensual, Semestral..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <datalist id="modalidades-list">
                        @foreach ($modalidades as $m)
                            <option value="{{ $m }}">
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Patente / Dominio</label>
                    <input type="text" name="patente_vehiculo" value="{{ old('patente_vehiculo', $poliza->patente_vehiculo) }}"
                           placeholder="Ej: AB123CD"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Compañía Aseguradora</label>
                    <input type="text" name="compania_aseguradora" value="{{ old('compania_aseguradora', $poliza->compania_aseguradora) }}"
                           placeholder="Ej: Federación Patronal, Rivadavia..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Origen</label>
                    <input type="text" name="archivo_origen" value="{{ old('archivo_origen', $poliza->archivo_origen ?: 'CARGA_MANUAL') }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Observaciones</label>
                <textarea name="observaciones" rows="3"
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('observaciones', $poliza->observaciones) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ request('from') === 'auditoria' ? route('auditoria.index') : route('polizas.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Cancelar
                </a>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-mgc-navy hover:bg-mgc-navy-light text-white text-sm font-semibold shadow-sm transition">
                    {{ $esEdicion ? 'Guardar Cambios' : 'Crear Póliza' }}
                </button>
            </div>
        </form>
    </div>
@endsection
