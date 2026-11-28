<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Poliza;
use App\Models\Recordatorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecordatorioController extends Controller
{
    public function index(): View
    {
        $polizas = Poliza::with(['cliente', 'vendedor'])->get();

        $alertasVencimiento = $polizas
            ->filter(fn ($p) => in_array($p->situacion_actual, [
                Poliza::SITUACION_POR_VENCER,
                Poliza::SITUACION_VENCIDA,
            ], true))
            ->sortBy(fn ($p) => $p->dias_para_vencer ?? 9999)
            ->values();

        $oportunidades = Cliente::with(['polizas', 'vendedorHabitual'])
            ->get()
            ->filter(fn ($c) => $c->metricas['estado_cliente'] === Cliente::ESTADO_OPORTUNIDAD)
            ->values();

        $recordatorios = Recordatorio::with(['cliente', 'poliza'])
            ->orderByRaw("CASE WHEN estado = 'pendiente' THEN 0 ELSE 1 END")
            ->orderBy('fecha_programada')
            ->get();

        return view('recordatorios.index', [
            'alertasVencimiento' => $alertasVencimiento,
            'oportunidades' => $oportunidades,
            'recordatorios' => $recordatorios,
            'clientes' => Cliente::orderBy('apellido')->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'poliza_id' => ['nullable', 'exists:polizas,id'],
            'tipo' => ['required', 'in:renovacion,vencida,oportunidad,cobranza,otro'],
            'canal' => ['required', 'in:whatsapp,email,llamada'],
            'fecha_programada' => ['nullable', 'date'],
            'mensaje' => ['nullable', 'string'],
        ]);

        $data['estado'] = 'pendiente';
        Recordatorio::create($data);

        return redirect()
            ->route('recordatorios.index')
            ->with('success', 'Recordatorio programado correctamente.');
    }

    public function marcarEnviado(Recordatorio $recordatorio): RedirectResponse
    {
        $recordatorio->update([
            'estado' => 'enviado',
            'enviado_at' => now(),
        ]);

        return redirect()
            ->route('recordatorios.index')
            ->with('success', 'Recordatorio marcado como enviado.');
    }

    public function destroy(Recordatorio $recordatorio): RedirectResponse
    {
        $recordatorio->delete();

        return redirect()
            ->route('recordatorios.index')
            ->with('success', 'Recordatorio eliminado.');
    }
}
