<?php

namespace App\Console\Commands;

use App\Services\ImportadorExcel;
use Illuminate\Console\Command;

class DemoImportar extends Command
{
    protected $signature = 'demo:importar {archivo : Ruta al .xlsx con el formato de datos de ejemplo}';

    protected $description = 'Reemplaza los datos con los de un Excel (obras, Flujorama, ODCs, clientes y movimientos)';

    public function handle(ImportadorExcel $importador): int
    {
        $archivo = $this->argument('archivo');
        if (! is_file($archivo)) {
            $this->error("No existe el archivo: {$archivo}");

            return self::FAILURE;
        }

        try {
            $conteo = $importador->importar($archivo);
        } catch (\Throwable $e) {
            $this->error('No se importó nada: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->table(['Hoja', 'Filas'], collect($conteo)->map(fn ($n, $hoja) => [$hoja, $n])->values());
        $this->info('Datos importados.');

        return self::SUCCESS;
    }
}
