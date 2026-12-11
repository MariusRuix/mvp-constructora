<?php

namespace App\Services;

use App\Models\Obra;
use App\Models\Partida;
use Illuminate\Support\Collection;

/** Reglas de negocio del Flujorama. Todas viven aquí (ver spec, "Supuestos"). */
class CalculosObra
{
    public const SIN_CONTRATAR = 'Sin contratar';

    public const SOBRE_PRESUPUESTO = 'Sobre presupuesto';

    public const LIQUIDADO = 'Liquidado';

    public const EN_CURSO = 'En curso';

    public const ESTATUS = [self::SOBRE_PRESUPUESTO, self::EN_CURSO, self::LIQUIDADO, self::SIN_CONTRATAR];

    /** Espera la obra con partidas y ordenesCambio cargadas. */
    public function resumen(Obra $obra): array
    {
        $p = $obra->partidas;
        $costo = $p->sum(fn (Partida $x) => $this->costoProyectado($x));
        $indirecto = $costo * config('castelli.indirecto');
        $odcsCliente = $obra->ordenesCambio->where('tipo', 'Cliente')->where('estatus', 'Autorizada')->sum('monto');
        $contratoTotal = $obra->contrato_cliente + $odcsCliente;
        $utilidad = $contratoTotal - $costo - $indirecto;
        $porcentaje = $contratoTotal > 0 ? $utilidad / $contratoTotal : 0;

        return [
            'presupuesto' => $p->sum('presupuesto'),
            'contratado' => $p->sum('contratado'),
            'pagado' => $p->sum('pagado'),
            'saldo' => $p->sum('contratado') - $p->sum('pagado'),
            'costo' => $costo,
            'indirecto' => $indirecto,
            'costo_total' => $costo + $indirecto,
            'contrato_cliente' => $obra->contrato_cliente,
            'odcs_cliente' => $odcsCliente,
            'contrato_total' => $contratoTotal,
            'utilidad' => $utilidad,
            'utilidad_pct' => $porcentaje,
            'vs_meta' => $porcentaje - config('castelli.utilidad_meta'),
            'semaforo' => $this->semaforo($porcentaje),
            'odcs_pendientes' => $obra->ordenesCambio->where('estatus', 'Pendiente')->sum('monto'),
        ];
    }

    public function costoProyectado(Partida $p): float
    {
        return max($p->presupuesto, $p->contratado);
    }

    public function estatus(Partida $p): string
    {
        return match (true) {
            $p->contratado == 0 => self::SIN_CONTRATAR,
            $p->contratado > $p->presupuesto * 1.05 => self::SOBRE_PRESUPUESTO,
            $p->pagado >= $p->contratado * 0.999 => self::LIQUIDADO,
            default => self::EN_CURSO,
        };
    }

    /** verde: en meta o arriba · amarillo: hasta la tolerancia abajo · rojo: más abajo */
    public function semaforo(float $porcentaje): string
    {
        $meta = config('castelli.utilidad_meta');

        return match (true) {
            $porcentaje >= $meta => 'verde',
            $porcentaje >= $meta - config('castelli.tolerancia_amarillo') => 'amarillo',
            default => 'rojo',
        };
    }

    /** @return Collection<string, array{presupuesto: float, contratado: float, pagado: float, saldo: float}> */
    public function porCategoria(Collection $partidas): Collection
    {
        return $partidas->groupBy('categoria')->map(fn (Collection $g) => [
            'presupuesto' => $g->sum('presupuesto'),
            'contratado' => $g->sum('contratado'),
            'pagado' => $g->sum('pagado'),
            'saldo' => $g->sum('contratado') - $g->sum('pagado'),
        ]);
    }

    /**
     * Cobranza sin IVA, en la misma base que las obras.
     * shortcut: lo cobrado se desglosa con la tasa general; cambiar si hay facturas con otra tasa de IVA.
     */
    public function cobranza(Collection $movimientos): array
    {
        $facturado = (float) $movimientos->sum('importe');
        $cobrado = $movimientos->sum('pago') / (1 + config('castelli.iva'));

        return ['facturado' => $facturado, 'cobrado' => $cobrado, 'por_cobrar' => $facturado - $cobrado];
    }

    /** Suma los resúmenes de varias obras y recalcula el % del grupo. */
    public function totalGrupo(Collection $resumenes): array
    {
        $suma = fn ($k) => $resumenes->sum($k);
        $contrato = $suma('contrato_total');
        $pct = $contrato > 0 ? $suma('utilidad') / $contrato : 0;

        return [
            'contrato_total' => $contrato,
            'pagado' => $suma('pagado'),
            'saldo' => $suma('saldo'),
            'utilidad' => $suma('utilidad'),
            'utilidad_pct' => $pct,
            'vs_meta' => $pct - config('castelli.utilidad_meta'),
            'semaforo' => $this->semaforo($pct),
            'odcs_pendientes' => $suma('odcs_pendientes'),
        ];
    }
}
