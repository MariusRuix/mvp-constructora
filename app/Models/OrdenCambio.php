<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdenCambio extends Model
{
    protected $table = 'ordenes_cambio';

    protected $guarded = [];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'float',
    ];

    public function obra(): BelongsTo
    {
        return $this->belongsTo(Obra::class);
    }
}
