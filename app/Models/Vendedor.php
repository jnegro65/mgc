<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendedor extends Model
{
    protected $table = 'vendedores';

    protected $fillable = [
        'nick',
        'nombre_completo',
        'dni_cuit',
        'telefono',
        'email',
        'porcentaje_comision',
        'estado',
        'notas',
    ];

    protected $casts = [
        'porcentaje_comision' => 'decimal:2',
    ];

    public const ESTADOS = [
        'Activo',
        'Inactivo',
        'Pendiente Asignar',
    ];

    public function polizas(): HasMany
    {
        return $this->hasMany(Poliza::class, 'vendedor_id');
    }

    public function clientesHabituales(): HasMany
    {
        return $this->hasMany(Cliente::class, 'vendedor_habitual_id');
    }

    public function getMetricasAttribute(): array
    {
        $polizas = $this->relationLoaded('polizas') ? $this->polizas : $this->polizas()->get();

        $totales = $polizas->count();
        $vigentesAlDia = 0;
        $porVencer = 0;
        $vencidas = 0;
        $errorFechas = 0;
        $anuladas = 0;
        $saldoTotal = 0.0;

        foreach ($polizas as $poliza) {
            $sit = $poliza->situacion_actual;
            if ($sit === Poliza::SITUACION_VIGENTE) {
                $vigentesAlDia++;
            } elseif ($sit === Poliza::SITUACION_POR_VENCER) {
                $porVencer++;
            } elseif ($sit === Poliza::SITUACION_VENCIDA) {
                $vencidas++;
            } elseif ($sit === Poliza::SITUACION_ERROR_FECHAS) {
                $errorFechas++;
            } elseif ($sit === Poliza::SITUACION_ANULADA) {
                $anuladas++;
            }
            $saldoTotal += (float) ($poliza->saldo ?? 0);
        }

        // Exact match with Excel formula: Vigentes Activas = Vigente al Día + Por Vencer (<=30d) + Error en Fechas
        $vigentesActivas = $vigentesAlDia + $porVencer + $errorFechas;

        return [
            'totales' => $totales,
            'vigentes_al_dia' => $vigentesAlDia,
            'vigentes_activas' => $vigentesActivas,
            'por_vencer' => $porVencer,
            'vencidas' => $vencidas,
            'error_fechas' => $errorFechas,
            'anuladas' => $anuladas,
            'saldo_total' => $saldoTotal,
        ];
    }
}
