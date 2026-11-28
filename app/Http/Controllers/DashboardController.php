<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Poliza;
use App\Models\Vendedor;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $polizas = Poliza::with(['cliente', 'vendedor'])->get();
        $clientes = Cliente::with(['polizas', 'vendedorHabitual'])->get();
        $vendedores = Vendedor::with('polizas')->get();

        $totalPolizas = $polizas->count();
        $vigentesAlDia = $polizas->filter(fn ($p) => $p->situacion_actual === Poliza::SITUACION_VIGENTE)->count();
        $porVencer = $polizas->filter(fn ($p) => $p->situacion_actual === Poliza::SITUACION_POR_VENCER)->count();
        $vencidas = $polizas->filter(fn ($p) => $p->situacion_actual === Poliza::SITUACION_VENCIDA)->count();
        $errorFechas = $polizas->filter(fn ($p) => $p->situacion_actual === Poliza::SITUACION_ERROR_FECHAS)->count();
        $revisarFecha = $polizas->filter(fn ($p) => $p->situacion_actual === Poliza::SITUACION_REVISAR_FECHA)->count();
        $anuladas = $polizas->filter(fn ($p) => $p->situacion_actual === Poliza::SITUACION_ANULADA)->count();

        $clientesSinCobertura = $clientes->filter(fn ($c) => $c->metricas['estado_cliente'] === Cliente::ESTADO_OPORTUNIDAD);
        $saldoInformado = (float) $polizas->sum(fn ($p) => (float) ($p->saldo ?? 0));
        $auditoriaPendientes = $polizas->filter(fn ($p) => $p->tiene_inconsistencias)->count();

        $kpis = [
            'total_polizas' => $totalPolizas,
            'vigentes_al_dia' => $vigentesAlDia,
            'por_vencer' => $porVencer,
            'vencidas_o_error' => $vencidas + $errorFechas,
            'clientes_sin_cobertura' => $clientesSinCobertura->count(),
            'saldo_informado' => $saldoInformado,
            'auditoria_pendientes' => $auditoriaPendientes,
            'total_clientes' => $clientes->count(),
        ];

        $pct = fn (int $n): float => $totalPolizas > 0 ? round(($n / $totalPolizas) * 100, 1) : 0.0;

        $estadosOperativos = [
            [
                'situacion' => Poliza::SITUACION_VIGENTE,
                'cantidad' => $vigentesAlDia,
                'porcentaje' => $pct($vigentesAlDia),
                'accion' => 'Seguimiento normal / control de cobranza de cuotas',
                'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'bar' => 'bg-emerald-500',
            ],
            [
                'situacion' => Poliza::SITUACION_POR_VENCER,
                'cantidad' => $porVencer,
                'porcentaje' => $pct($porVencer),
                'accion' => 'Prioridad alta: contactar para gestionar renovación',
                'badge' => 'bg-amber-100 text-amber-800 border-amber-200',
                'bar' => 'bg-amber-500',
            ],
            [
                'situacion' => Poliza::SITUACION_VENCIDA,
                'cantidad' => $vencidas,
                'porcentaje' => $pct($vencidas),
                'accion' => 'Verificar si renovó fuera de planilla o recapturar cliente',
                'badge' => 'bg-rose-100 text-rose-800 border-rose-200',
                'bar' => 'bg-rose-500',
            ],
            [
                'situacion' => Poliza::SITUACION_ERROR_FECHAS,
                'cantidad' => $errorFechas,
                'porcentaje' => $pct($errorFechas),
                'accion' => 'Corregir Vigencia Hasta (fecha anterior a Vigencia Desde)',
                'badge' => 'bg-purple-100 text-purple-800 border-purple-200',
                'bar' => 'bg-purple-500',
            ],
            [
                'situacion' => Poliza::SITUACION_ANULADA,
                'cantidad' => $anuladas,
                'porcentaje' => $pct($anuladas),
                'accion' => 'Conservar como historial y ofrecer nueva cotización',
                'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                'bar' => 'bg-slate-400',
            ],
        ];

        if ($revisarFecha > 0) {
            $estadosOperativos[] = [
                'situacion' => Poliza::SITUACION_REVISAR_FECHA,
                'cantidad' => $revisarFecha,
                'porcentaje' => $pct($revisarFecha),
                'accion' => 'Completar fecha de Vigencia Hasta',
                'badge' => 'bg-orange-100 text-orange-800 border-orange-200',
                'bar' => 'bg-orange-500',
            ];
        }

        $resumenVendedores = $vendedores
            ->map(function (Vendedor $v) {
                return [
                    'vendedor' => $v,
                    'metricas' => $v->metricas,
                ];
            })
            ->sortByDesc(fn ($item) => $item['metricas']['totales'])
            ->values();

        $proximosVencimientos = $polizas
            ->filter(fn ($p) => in_array($p->situacion_actual, [
                Poliza::SITUACION_POR_VENCER,
                Poliza::SITUACION_VENCIDA,
                Poliza::SITUACION_ERROR_FECHAS,
            ], true))
            ->sortBy(fn ($p) => $p->dias_para_vencer ?? 9999)
            ->take(10)
            ->values();

        $resumenRamos = $polizas
            ->groupBy(fn ($p) => $p->ramo ?: 'Sin Ramo')
            ->map(fn ($group, $ramo) => [
                'ramo' => $ramo,
                'cantidad' => $group->count(),
                'porcentaje' => $pct($group->count()),
                'saldo' => (float) $group->sum(fn ($p) => (float) ($p->saldo ?? 0)),
            ])
            ->sortByDesc('cantidad')
            ->values();

        return view('dashboard', [
            'kpis' => $kpis,
            'estadosOperativos' => $estadosOperativos,
            'resumenVendedores' => $resumenVendedores,
            'proximosVencimientos' => $proximosVencimientos,
            'resumenRamos' => $resumenRamos,
            'fechaReferencia' => Carbon::today()->format('d/m/Y'),
        ]);
    }
}
