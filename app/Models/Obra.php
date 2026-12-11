<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obra extends Model
{
    protected $guarded = [];

    // shortcut: montos como float, suficiente para una demo; usar decimal:2 + brick/money si se manejan pagos reales.
    protected $casts = [
        'inicio' => 'date',
        'fin_estimado' => 'date',
        'avance_fisico' => 'float',
        'contrato_cliente' => 'float',
    ];

    public function getRouteKeyName(): string
    {
        return 'clave';
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function partidas(): HasMany
    {
        return $this->hasMany(Partida::class);
    }

    public function ordenesCambio(): HasMany
    {
        return $this->hasMany(OrdenCambio::class)->orderBy('fecha');
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }
}
