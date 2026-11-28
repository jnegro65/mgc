<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recordatorio extends Model
{
    protected $table = 'recordatorios';

    protected $fillable = [
        'cliente_id',
        'poliza_id',
        'tipo',
        'canal',
        'fecha_programada',
        'estado',
        'mensaje',
        'enviado_at',
    ];

    protected $casts = [
        'fecha_programada' => 'datetime',
        'enviado_at' => 'datetime',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function poliza(): BelongsTo
    {
        return $this->belongsTo(Poliza::class, 'poliza_id');
    }
}
