<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poliza extends Model
{
    protected $table = 'polizas';

    protected $fillable = [
        'codigo',
        'cliente_id',
        'vendedor_id',
        'archivo_origen',
        'fecha_emision',
        'ramo',
        'nro_poliza',
        'vigencia_desde',
        'vigencia_hasta',
        'saldo',
        'estado_origen',
        'patente_vehiculo',
        'compania_aseguradora',
        'modalidad_pago',
        'observaciones',
    ];

    protected $casts = [
        'fecha_emision' => 'date',
        'vigencia_desde' => 'date',
        'vigencia_hasta' => 'date',
        'saldo' => 'decimal:2',
    ];

    public const SITUACION_VIGENTE = 'Vigente al Día';
    public const SITUACION_POR_VENCER = 'Por Vencer (<=30d)';
    public const SITUACION_VENCIDA = 'Vencida';
    public const SITUACION_ERROR_FECHAS = 'Error en Fechas';
    public const SITUACION_REVISAR_FECHA = 'Revisar Fecha';
    public const SITUACION_ANULADA = 'Anulada';

    public const RAMOS_SUGERIDOS = [
        'Automotores',
        'Motos',
        'Accidentes Personales Individual',
        'Accidentes Personales Colectivo',
        'Hogar',
        'Comercio',
        'Vida',
        'Cauciones',
        'Otros',
    ];

    public const MODALIDADES_PAGO = [
        'Mensual',
        'Trimestral',
        'Semestral',
        'Anual',
        'Contado',
        'Débito Automático',
        'Tarjeta de Crédito',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Vendedor::class, 'vendedor_id');
    }

    public function recordatorios(): HasMany
    {
        return $this->hasMany(Recordatorio::class, 'poliza_id');
    }

    public function getDiasParaVencerAttribute(): ?int
    {
        if ($this->estado_origen === 'Anulado' || ! $this->vigencia_hasta) {
            return null;
        }

        return (int) Carbon::today()->diffInDays($this->vigencia_hasta->copy()->startOfDay(), false);
    }

    public function getSituacionActualAttribute(): string
    {
        if ($this->estado_origen === 'Anulado') {
            return self::SITUACION_ANULADA;
        }

        if (! $this->vigencia_hasta) {
            return self::SITUACION_REVISAR_FECHA;
        }

        if ($this->vigencia_desde && $this->vigencia_hasta->lt($this->vigencia_desde)) {
            return self::SITUACION_ERROR_FECHAS;
        }

        $dias = $this->dias_para_vencer;

        if ($dias < 0) {
            return self::SITUACION_VENCIDA;
        }

        if ($dias <= 30) {
            return self::SITUACION_POR_VENCER;
        }

        return self::SITUACION_VIGENTE;
    }

    public function getDatosFaltantesAttribute(): array
    {
        $errores = [];

        if ($this->vigencia_desde && $this->vigencia_hasta && $this->vigencia_hasta->lt($this->vigencia_desde)) {
            $errores[] = 'Vigencia Hasta anterior a Desde (revisar año)';
        }

        if (! $this->fecha_emision) {
            $errores[] = 'Falta Fecha Emisión';
        } elseif ($this->fecha_emision->gt(Carbon::today())) {
            $errores[] = 'Fecha Emisión futura (revisar año)';
        }

        if (! $this->vigencia_desde) {
            $errores[] = 'Falta Vigencia Desde';
        }

        if (! $this->vigencia_hasta) {
            $errores[] = 'Falta Vigencia Hasta';
        }

        if (! $this->nro_poliza) {
            $errores[] = 'Falta Nro Póliza';
        }

        if (! $this->ramo) {
            $errores[] = 'Falta Ramo';
        }

        $cliente = $this->relationLoaded('cliente') ? $this->cliente : $this->cliente()->first();
        if (! $cliente || ! $cliente->telefono_principal) {
            $errores[] = 'Falta Teléfono';
        }

        if ($this->saldo === null) {
            $errores[] = 'Falta Saldo';
        }

        $vendedor = $this->relationLoaded('vendedor') ? $this->vendedor : $this->vendedor()->first();
        if (! $vendedor || mb_strtoupper($vendedor->nick) === 'SIN ASIGNAR') {
            $errores[] = 'Falta Vendedor';
        }

        return $errores;
    }

    public function getTieneInconsistenciasAttribute(): bool
    {
        return count($this->datos_faltantes) > 0;
    }

    public static function generarCodigo(): string
    {
        $max = self::query()
            ->pluck('codigo')
            ->map(fn ($c) => (int) preg_replace('/\D+/', '', (string) $c))
            ->max() ?? 0;

        return 'POL-' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}
