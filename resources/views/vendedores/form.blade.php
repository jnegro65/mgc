@extends('layouts.app')

@section('title', $esEdicion ? 'Editar Vendedor ' . $vendedor->nick : 'Nuevo Vendedor')
@section('header', $esEdicion ? 'Editar Vendedor — ' . $vendedor->nick : 'Nuevo Vendedor / Productor')
@section('subheader', 'Completá los datos personales, contacto y esquema de comisiones.')

@section('content')
    <div class="max-w-2xl">
        <form method="POST"
              action="{{ $esEdicion ? route('vendedores.update', $vendedor) : route('vendedores.store') }}"
              class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf
            @if ($esEdicion)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nick Vendedor *</label>
                    <input type="text" name="nick" required value="{{ old('nick', $vendedor->nick) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Estado *</label>
                    <select name="estado" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach ($estados as $est)
                            <option value="{{ $est }}" @selected(old('estado', $vendedor->estado) === $est)>{{ $est }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre Completo</label>
                    <input type="text" name="nombre_completo" value="{{ old('nombre_completo', $vendedor->nombre_completo) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">DNI / CUIT</label>
                    <input type="text" name="dni_cuit" value="{{ old('dni_cuit', $vendedor->dni_cuit) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Teléfono</label>
                    <input type="text" name="telefono" value="{{ old('telefono', $vendedor->telefono) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $vendedor->email) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">% Comisión</label>
                    <input type="number" step="0.01" min="0" max="100" name="porcentaje_comision" value="{{ old('porcentaje_comision', $vendedor->porcentaje_comision) }}"
                           placeholder="Ej: 15.00"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Notas</label>
                <textarea name="notas" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('notas', $vendedor->notas) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('vendedores.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancelar</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-mgc-navy hover:bg-mgc-navy-light text-white text-sm font-semibold shadow-sm">
                    {{ $esEdicion ? 'Guardar Cambios' : 'Crear Vendedor' }}
                </button>
            </div>
        </form>
    </div>
@endsection
