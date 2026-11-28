@extends('layouts.app')

@section('title', 'Vendedores / Productores')
@section('header', 'Tabla Maestra de Vendedores / Productores')
@section('subheader', 'Gestión de cartera, comisiones y datos personales por Nick de vendedor')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('vendedores.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-mgc-navy hover:bg-mgc-navy-light text-white text-sm font-semibold shadow-sm">
            + Nuevo Vendedor
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Nick / Nombre</th>
                        <th class="px-4 py-3 text-left">Contacto</th>
                        <th class="px-3 py-3 text-center">% Com.</th>
                        <th class="px-3 py-3 text-left">Estado</th>
                        <th class="px-3 py-3 text-right">Total</th>
                        <th class="px-3 py-3 text-right">Vigentes</th>
                        <th class="px-3 py-3 text-right">Por Vencer</th>
                        <th class="px-3 py-3 text-right">Vencidas</th>
                        <th class="px-3 py-3 text-right">Anuladas</th>
                        <th class="px-4 py-3 text-right">Saldo Cartera ($)</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($vendedores as $v)
                        @php $m = $v->metricas; @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3">
                                <a href="{{ route('polizas.index', ['vendedor_id' => $v->id]) }}" class="font-bold text-mgc-navy hover:underline">{{ $v->nick }}</a>
                                <div class="text-xs text-slate-400">{{ $v->nombre_completo ?: 'Completar nombre' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                <div>{{ $v->telefono ?: '—' }}</div>
                                <div class="text-slate-400">{{ $v->email ?: '' }}</div>
                            </td>
                            <td class="px-3 py-3 text-center font-semibold text-slate-700">
                                {{ $v->porcentaje_comision !== null ? number_format($v->porcentaje_comision, 2, ',', '.') . '%' : '—' }}
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $v->estado === 'Activo' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $v->estado }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-right font-bold">{{ $m['totales'] }}</td>
                            <td class="px-3 py-3 text-right text-emerald-700 font-semibold">{{ $m['vigentes_activas'] }}</td>
                            <td class="px-3 py-3 text-right text-amber-700 font-semibold">{{ $m['por_vencer'] }}</td>
                            <td class="px-3 py-3 text-right text-rose-600 font-semibold">{{ $m['vencidas'] }}</td>
                            <td class="px-3 py-3 text-right text-slate-500">{{ $m['anuladas'] }}</td>
                            <td class="px-4 py-3 text-right font-mono text-slate-700">$ {{ number_format($m['saldo_total'], 2, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('vendedores.edit', $v) }}" class="inline-flex px-2 py-1 rounded text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">Editar</a>
                                <form method="POST" action="{{ route('vendedores.destroy', $v) }}" class="inline" onsubmit="return confirm('¿Eliminar al vendedor {{ $v->nick }}? Sus pólizas quedarán sin asignar.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex px-2 py-1 rounded text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
