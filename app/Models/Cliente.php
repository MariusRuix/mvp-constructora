<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $guarded = [];

    public function obras(): HasMany
    {
        return $this->hasMany(Obra::class);
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoCliente::class)->orderBy('fecha')->orderBy('folio');
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }
}
