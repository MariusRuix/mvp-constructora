<?php

namespace App\Services;

use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\MovimientoCliente;
use App\Models\Obra;
use App\Models\OrdenCambio;
use App\Models\Partida;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use RuntimeException;

/**
 * Lee el Excel con el formato de "Datos de ejemplo Flujorama.xlsx" y reemplaza todos los datos.
 * Solo lee las columnas capturadas; los totales se recalculan en la app.
 */
class ImportadorExcel
{
    // hoja => [campo => encabezado (se compara por inicio, sin acentos ni mayúsculas)]
    private const HOJAS = [
        'Empresas' => ['nombre' => 'Empresa', 'razon_social' => 'Razon social', 'rfc' => 'RFC', 'domicilio' => 'Domicilio'],
        'Clientes' => ['nombre' => 'Cliente', 'rfc' => 'RFC', 'empresa' => 'Empresa'],
        'Obras' => [
            'clave' => 'Clave', 'nombre' => 'Obra', 'cliente' => 'Cliente', 'inicio' => 'Inicio',
            'fin_estimado' => 'Fin estimado', 'avance_fisico' => 'Avance fisico', 'contrato_cliente' => 'Contrato cliente',
            'empresa' => 'Empresa',
        ],
        'Flujorama' => [
            'obra' => 'Obra', 'proveedor' => 'Proveedor', 'tipo' => 'Tipo', 'categoria' => 'Categoria',
            'concepto' => 'Concepto', 'presupuesto' => 'Presupuesto', 'contratado' => 'Total contratado', 'pagado' => 'Total pagado',
        ],
        'Ordenes de cambio' => [
            'obra' => 'Obra', 'folio' => 'Folio', 'fecha' => 'Fecha', 'solicitante' => 'Solicitante',
            'concepto' => 'Concepto', 'tipo' => 'Tipo', 'monto' => 'Monto', 'estatus' => 'Estatus',
        ],
        'Movimientos clientes' => [
            'cliente' => 'Cliente', 'obra' => 'Obra', 'fecha' => 'Fecha factura', 'tipo' => 'Tipo', 'folio' => 'Folio',
            'descripcion' => 'Descripcion', 'importe' => 'Importe', 'fecha_pago' => 'Fecha de pago', 'pago' => 'Pago',
        ],
    ];

    // Agregados después del primer formato: los Excel anteriores no los traen y deben seguir importando.
    private const OPCIONALES = ['Empresas', 'Empresas.razon_social', 'Empresas.rfc', 'Empresas.domicilio', 'Clientes.empresa', 'Obras.empresa'];

    /** @return array<string,int> filas importadas por hoja */
    public function importar(string $archivo): array
    {
        // Lector Xlsx fijo: los archivos subidos llegan sin extensión en la ruta temporal.
        $libro = IOFactory::createReader('Xlsx')->setReadDataOnly(true)->load($archivo);
        $hojas = array_map(fn ($hoja) => $this->filas($libro, $hoja), array_combine(array_keys(self::HOJAS), array_keys(self::HOJAS)));
        $fechaCorte = $this->fechaCorte($libro);

        $conteo = DB::transaction(function () use ($hojas) {
            MovimientoCliente::query()->delete();
            OrdenCambio::query()->delete();
            Partida::query()->delete();
            Obra::query()->delete();
            Cliente::query()->delete();
            Empresa::query()->delete();

            // Sin hoja Empresas (formato anterior): una sola empresa con los datos de config y todo se le asigna.
            $sinEmpresas = $hojas['Empresas'] === null;
            if ($sinEmpresas) {
                $config = config('castelli.empresa');
                $porOmision = Empresa::create([
                    'nombre' => Str::before($config['nombre'], ','),
                    'razon_social' => $config['nombre'], 'rfc' => $config['rfc'], 'domicilio' => $config['domicilio'],
                ])->id;
            }

            $empresas = [];
            foreach ($hojas['Empresas'] ?? [] as $n => $f) {
                $nombre = $this->texto($f, 'nombre', 'Empresas', $n);
                $empresas[$nombre] = Empresa::create([
                    'nombre' => $nombre, 'razon_social' => $f['razon_social'], 'rfc' => $f['rfc'], 'domicilio' => $f['domicilio'],
                ])->id;
            }

            $clientes = [];
            foreach ($hojas['Clientes'] as $n => $f) {
                $nombre = $this->texto($f, 'nombre', 'Clientes', $n);
                $clientes[$nombre] = Cliente::create([
                    'nombre' => $nombre, 'rfc' => $f['rfc'] ?: null,
                    'empresa_id' => $sinEmpresas ? $porOmision
                        : ($f['empresa'] === null ? null : $this->ref($empresas, $f['empresa'], 'empresa', 'Clientes', $n)),
                ])->id;
            }

            $obras = [];
            foreach ($hojas['Obras'] as $n => $f) {
                $obra = Obra::create([
                    'clave' => $this->texto($f, 'clave', 'Obras', $n),
                    'nombre' => $this->texto($f, 'nombre', 'Obras', $n),
                    'cliente_id' => $this->ref($clientes, $f['cliente'], 'cliente', 'Obras', $n),
                    'inicio' => $this->fecha($f['inicio'], 'Obras', $n),
                    'fin_estimado' => $f['fin_estimado'] === null ? null : $this->fecha($f['fin_estimado'], 'Obras', $n),
                    'avance_fisico' => $this->numero($f['avance_fisico'], 'Obras', $n),
                    'contrato_cliente' => $this->numero($f['contrato_cliente'], 'Obras', $n),
                    'empresa_id' => $sinEmpresas ? $porOmision
                        : $this->ref($empresas, $this->texto($f, 'empresa', 'Obras', $n), 'empresa', 'Obras', $n),
                ]);
                $obras[$obra->clave] = $obra->id;
            }

            foreach ($hojas['Flujorama'] as $n => $f) {
                Partida::create([
                    'obra_id' => $this->ref($obras, $f['obra'], 'obra', 'Flujorama', $n),
                    'proveedor' => $this->texto($f, 'proveedor', 'Flujorama', $n),
                    'tipo' => $this->texto($f, 'tipo', 'Flujorama', $n),
                    'categoria' => $this->texto($f, 'categoria', 'Flujorama', $n),
                    'concepto' => $this->texto($f, 'concepto', 'Flujorama', $n),
                    'presupuesto' => $this->numero($f['presupuesto'], 'Flujorama', $n),
                    'contratado' => $this->numero($f['contratado'], 'Flujorama', $n),
                    'pagado' => $this->numero($f['pagado'], 'Flujorama', $n),
                ]);
            }

            foreach ($hojas['Ordenes de cambio'] as $n => $f) {
                OrdenCambio::create([
                    'obra_id' => $this->ref($obras, $f['obra'], 'obra', 'Ordenes de cambio', $n),
                    'folio' => $this->texto($f, 'folio', 'Ordenes de cambio', $n),
                    'fecha' => $this->fecha($f['fecha'], 'Ordenes de cambio', $n),
                    'solicitante' => (string) $f['solicitante'],
                    'concepto' => $this->texto($f, 'concepto', 'Ordenes de cambio', $n),
                    'tipo' => $this->texto($f, 'tipo', 'Ordenes de cambio', $n),
                    'monto' => $this->numero($f['monto'], 'Ordenes de cambio', $n),
                    'estatus' => $this->texto($f, 'estatus', 'Ordenes de cambio', $n),
                ]);
            }

            foreach ($hojas['Movimientos clientes'] as $n => $f) {
                $importe = $this->numero($f['importe'], 'Movimientos clientes', $n);
                MovimientoCliente::create([
                    'cliente_id' => $this->ref($clientes, $f['cliente'], 'cliente', 'Movimientos clientes', $n),
                    'obra_id' => $f['obra'] === null ? null : $this->ref($obras, $f['obra'], 'obra', 'Movimientos clientes', $n),
                    'fecha' => $this->fecha($f['fecha'], 'Movimientos clientes', $n),
                    'tipo' => $this->texto($f, 'tipo', 'Movimientos clientes', $n),
                    'folio' => $this->texto($f, 'folio', 'Movimientos clientes', $n),
                    'descripcion' => (string) $f['descripcion'],
                    'importe' => $importe,
                    'iva' => round($importe * config('castelli.iva'), 2),
                    'fecha_pago' => $f['fecha_pago'] === null ? null : $this->fecha($f['fecha_pago'], 'Movimientos clientes', $n),
                    'pago' => $f['pago'] === null ? 0 : $this->numero($f['pago'], 'Movimientos clientes', $n),
                ]);
            }

            return array_map('count', array_filter($hojas, fn ($h) => $h !== null));
        });

        Cache::forever('castelli.fecha_corte', $fechaCorte);

        return $conteo;
    }

    /** @return array<int,array<string,mixed>>|null filas con datos, indexadas por su número de fila en Excel; null si falta una hoja opcional */
    private function filas(Spreadsheet $libro, string $hoja): ?array
    {
        $sheet = $libro->getSheetByName($hoja);
        if (! $sheet) {
            return in_array($hoja, self::OPCIONALES, true) ? null : throw new RuntimeException("Falta la hoja «{$hoja}».");
        }
        $datos = $sheet->toArray(null, false, false, false);
        $encabezados = array_map(fn ($e) => $this->normalizar((string) $e), array_shift($datos) ?? []);

        $columnas = [];
        foreach (self::HOJAS[$hoja] as $campo => $esperado) {
            $i = collect($encabezados)->search(fn ($e) => str_starts_with($e, $this->normalizar($esperado)));
            if ($i === false && ! in_array("$hoja.$campo", self::OPCIONALES, true)) {
                throw new RuntimeException("Hoja «{$hoja}»: falta la columna «{$esperado}». Revisa que los encabezados estén en la fila 1.");
            }
            $columnas[$campo] = $i === false ? null : $i;
        }

        $filas = [];
        foreach ($datos as $i => $fila) {
            $valores = array_map(fn ($c) => $c === null ? null : (is_string($fila[$c] ?? null) ? (trim($fila[$c]) ?: null) : ($fila[$c] ?? null)), $columnas);
            // La primera columna identifica la fila (obra, cliente); sin ella es una fila de totales o notas.
            if (reset($valores) !== null) {
                $filas[$i + 2] = $valores;
            }
        }

        return $filas;
    }

    private function fechaCorte(Spreadsheet $libro): ?string
    {
        foreach ($libro->getSheetByName('Parametros')?->toArray(null, false, false, false) ?? [] as $fila) {
            if ($this->normalizar((string) ($fila[0] ?? '')) === 'fecha de corte') {
                return $this->fecha($fila[1], 'Parametros', 0);
            }
        }

        return null;
    }

    private function normalizar(string $texto): string
    {
        return mb_strtolower(trim(Str::ascii($texto)));
    }

    private function texto(array $fila, string $campo, string $hoja, int $n): string
    {
        $columna = self::HOJAS[$hoja][$campo];

        return (string) ($fila[$campo] ?? throw new RuntimeException("Hoja «{$hoja}», fila {$n}: la columna «{$columna}» está vacía."));
    }

    private function numero(mixed $valor, string $hoja, int $n): float
    {
        $valor ??= 0;
        if (is_string($valor)) {
            $valor = str_replace(['$', ',', ' '], '', $valor);
        }

        return is_numeric($valor) ? (float) $valor : throw new RuntimeException("Hoja «{$hoja}», fila {$n}: «{$valor}» no es un número.");
    }

    private function fecha(mixed $valor, string $hoja, int $n): string
    {
        try {
            return is_numeric($valor)
                ? Carbon::instance(Date::excelToDateTimeObject((float) $valor))->toDateString()
                : Carbon::createFromFormat('d/m/Y', (string) $valor)->toDateString();
        } catch (\Throwable) {
            throw new RuntimeException("Hoja «{$hoja}», fila {$n}: «{$valor}» no es una fecha válida (dd/mm/aaaa).");
        }
    }

    private function ref(array $ids, mixed $clave, string $que, string $hoja, int $n): int
    {
        $donde = match ($que) {
            'obra' => 'la obra «%s» no está en la hoja «Obras»',
            'empresa' => 'la empresa «%s» no está en la hoja «Empresas»',
            default => 'el cliente «%s» no está en la hoja «Clientes»',
        };

        return $ids[(string) $clave] ?? throw new RuntimeException("Hoja «{$hoja}», fila {$n}: ".sprintf($donde, $clave).'.');
    }
}
