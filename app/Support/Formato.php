<?php

namespace App\Support;

// Sin intl: number_format basta para pesos y porcentajes (Laragon suele traer intl apagado).
class Formato
{
    public static function dinero(float $monto): string
    {
        $texto = '$'.number_format(abs($monto), 0);

        return $monto < -0.5 ? '−'.$texto : $texto;
    }

    public static function pct(float $fraccion, int $decimales = 1): string
    {
        return ($fraccion < 0 ? '−' : '').number_format(abs($fraccion) * 100, $decimales).'%';
    }

    /** Diferencia en puntos porcentuales, con signo: "+1.2 pts" / "−4.1 pts". */
    public static function puntos(float $fraccion): string
    {
        return ($fraccion < 0 ? '−' : '+').number_format(abs($fraccion) * 100, 1).' pts';
    }
}
