@extends('layouts.app')

@section('title', $esEdicion ? 'Editar Cliente' : 'Nuevo Cliente')
@section('header', $esEdicion ? 'Editar Cliente — ' . $cliente->nombre_unificado : 'Registrar Nuevo Cliente')
@section('subheader', 'Completá los datos personales y de contacto para gestión y futuros recordatorios.')

@section('content')
    <div class="max-w-3xl">
        <form method="POST"
              action="{{ $esEdicion ? route('clientes.update', $cliente) : route('clientes.store') }}"
              class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf
            @if ($esEdicion)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Código Cliente</label>
                    <input type="text" name="codigo" value="{{ old('codigo', $cliente->codigo) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Apellido *</label>
                    <input type="text" name="apellido" required value="{{ old('apellido', $cliente->apellido) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre *</label>
                    <input type="text" name="nombre" required value="{{ old('nombre', $cliente->nombre) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">DNI / CUIT</label>
                    <input type="text" name="dni_cuit" value="{{ old('dni_cuit', $cliente->dni_cuit) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Teléfono Principal</label>
                    <input type="text" name="telefono_principal" value="{{ old('telefono_principal', $cliente->telefono_principal) }}"
                           placeholder="Ej: 3875521192"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Teléfono Alternativo</label>
                    <input type="text" name="telefono_alternativo" value="{{ old('telefono_alternativo', $cliente->telefono_alternativo) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $cliente->email) }}"
                           placeholder="cliente@ejemplo.com"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Vendedor Habitual</label>
                    <select name="vendedor_habitual_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">— Sin asignar —</option>
                        @foreach ($vendedores as $v)
                            <option value="{{ $v->id }}" @selected((string) old('vendedor_habitual_id', $cliente->vendedor_habitual_id) === (string) $v->id)>{{ $v->nick }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="whatsapp_opt_in" name="whatsapp_opt_in" value="1"
                       @checked(old('whatsapp_opt_in', $cliente->whatsapp_opt_in))
                       class="rounded border-slate-300 text-mgc-navy">
                <label for="whatsapp_opt_in" class="text-sm text-slate-700">Habilitado para recibir recordatorios por WhatsApp (Etapa 2)</label>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Notas</label>
                <textarea name="notas" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('notas', $cliente->notas) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                @if ($esEdicion)
                    <span class="text-xs text-slate-400">Al eliminar un cliente se borran también sus pólizas asociadas.</span>
                @else
                    <span></span>
                @endif
                <div class="flex items-center gap-3">
                    <a href="{{ route('clientes.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancelar</a>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-mgc-navy hover:bg-mgc-navy-light text-white text-sm font-semibold shadow-sm">
                        {{ $esEdicion ? 'Guardar Cambios' : 'Crear Cliente' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
