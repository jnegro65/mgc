<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'codigo',
        'apellido',
        'nombre',
        'dni_cuit',
        'telefono_principal',
        'telefono_alternativo',
        'email',
        'whatsapp_opt_in',
        'vendedor_habitual_id',
        'notas',
    ];

    protected $casts = [
        'whatsapp_opt_in' => 'boolean',
    ];

    public const ESTADO_ACTIVO = 'Activo Vigente';
    public const ESTADO_RENOVACION = 'Activo - Con Renovación Próxima';
    public const ESTADO_OPORTUNIDAD = 'Sin Cobertura Vigente (Oportunidad)';

    public function vendedorHabitual(): BelongsTo
    {
        return $this->belongsTo(Vendedor::class, 'vendedor_habitual_id');
    }

    public function polizas(): HasMany
    {
        return $this->hasMany(Poliza::class, 'cliente_id');
    }

    public function recordatorios(): HasMany
    {
        return $this->hasMany(Recordatorio::class, 'cliente_id');
    }

    public function getNombreUnificadoAttribute(): string
    {
        $apellido = mb_strtoupper(trim((string) $this->apellido));
        $nombre = mb_strtoupper(trim((string) $this->nombre));

        if ($apellido && $nombre) {
            return "{$apellido}, {$nombre}";
        }

        return $apellido ?: $nombre;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $raw = $this->telefono_principal ?: $this->telefono_alternativo;
        if (! $raw) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $raw);
        if (! $digits) {
            return null;
        }
        if (strlen($digits) === 10) {
            $digits = '549' . $digits;
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = '549' . substr($digits, 1);
        }

        return "https://wa.me/{$digits}";
    }

    public function getMetricasAttribute(): array
    {
        $polizas = $this->relationLoaded('polizas') ? $this->polizas : $this->polizas()->get();

        $totales = $polizas->count();
        $vigentes = 0;
        $porVencer = 0;
        $vencidas = 0;
        $anuladas = 0;
        $saldoTotal = 0.0;
        $ramos = [];

        foreach ($polizas as $poliza) {
            $sit = $poliza->situacion_actual;
            if (in_array($sit, [Poliza::SITUACION_VIGENTE, Poliza::SITUACION_POR_VENCER, Poliza::SITUACION_ERROR_FECHAS], true)) {
                $vigentes++;
            }
            if ($sit === Poliza::SITUACION_POR_VENCER) {
                $porVencer++;
            } elseif ($sit === Poliza::SITUACION_VENCIDA) {
                $vencidas++;
            } elseif ($sit === Poliza::SITUACION_ANULADA) {
                $anuladas++;
            }

            $saldoTotal += (float) ($poliza->saldo ?? 0);
            if ($poliza->ramo) {
                $ramos[$poliza->ramo] = true;
            }
        }

        if ($vigentes > 0 && $porVencer > 0) {
            $estado = self::ESTADO_RENOVACION;
        } elseif ($vigentes > 0) {
            $estado = self::ESTADO_ACTIVO;
        } else {
            $estado = self::ESTADO_OPORTUNIDAD;
        }

        return [
            'totales' => $totales,
            'vigentes' => $vigentes,
            'por_vencer' => $porVencer,
            'vencidas' => $vencidas,
            'anuladas' => $anuladas,
            'saldo_total' => $saldoTotal,
            'ramos' => implode(', ', array_keys($ramos)),
            'estado_cliente' => $estado,
        ];
    }

    public static function generarCodigo(): string
    {
        $max = self::query()
            ->pluck('codigo')
            ->map(fn ($c) => (int) preg_replace('/\D+/', '', (string) $c))
            ->max() ?? 0;

        return 'CLI-' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}
