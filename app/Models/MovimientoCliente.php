<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoCliente extends Model
{
    protected $table = 'movimientos_cliente';

    protected $guarded = [];

    protected $casts = [
        'fecha' => 'date',
        'fecha_pago' => 'date',
        'importe' => 'float',
        'iva' => 'float',
        'pago' => 'float',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function obra(): BelongsTo
    {
        return $this->belongsTo(Obra::class);
    }

    /** La cobranza cuenta para la empresa de la obra; sin obra, para la del cliente (spec multi-empresa). */
    public function empresaId(): ?int
    {
        return $this->obra?->empresa_id ?? $this->cliente?->empresa_id;
    }
}
