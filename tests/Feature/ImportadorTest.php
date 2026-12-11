<?php

use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\MovimientoCliente;
use App\Models\Obra;
use App\Models\OrdenCambio;
use App\Models\Partida;
use App\Services\ImportadorExcel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use PhpOffice\PhpSpreadsheet\IOFactory;

function excelDeEjemplo(): string
{
    return base_path('datos-ejemplo/Datos de ejemplo Flujorama.xlsx');
}

function conteos(): array
{
    return [Obra::count(), Partida::count(), OrdenCambio::count(), Cliente::count(), MovimientoCliente::count()];
}

/** Copia el Excel de ejemplo aplicando un cambio, para probar errores. */
function excelModificado(callable $cambio): string
{
    $libro = IOFactory::load(excelDeEjemplo());
    $cambio($libro);
    $ruta = tempnam(sys_get_temp_dir(), 'castelli').'.xlsx';
    IOFactory::createWriter($libro, 'Xlsx')->save($ruta);

    return $ruta;
}

it('importa el Excel de ejemplo completo', function () {
    $conteo = app(ImportadorExcel::class)->importar(excelDeEjemplo());

    expect(conteos())->toBe([3, 154, 7, 3, 28])
        ->and($conteo['Flujorama'])->toBe(154)
        ->and(Cache::get('castelli.fecha_corte'))->toBe('2026-11-30');

    $obra = Obra::firstWhere('clave', 'OB-01');
    expect($obra->contrato_cliente)->toBe(28_500_000.0)
        ->and($obra->avance_fisico)->toBe(0.85)
        ->and($obra->inicio->toDateString())->toBe('2025-08-04')
        ->and($obra->cliente->rfc)->toBe('IBV000000AA0');

    $nota = MovimientoCliente::firstWhere('tipo', 'Nota de crédito');
    expect($nota->importe)->toBe(-120_000.0)->and($nota->iva)->toBe(-19_200.0);
});

it('no duplica al importar dos veces', function () {
    $importador = app(ImportadorExcel::class);
    $importador->importar(excelDeEjemplo());
    $importador->importar(excelDeEjemplo());

    expect(conteos())->toBe([3, 154, 7, 3, 28]);
});

it('rechaza un archivo sin una columna y conserva los datos previos', function () {
    $importador = app(ImportadorExcel::class);
    $importador->importar(excelDeEjemplo());
    $roto = excelModificado(fn ($libro) => $libro->getSheetByName('Flujorama')->setCellValue('H1', 'Otra cosa'));

    expect(fn () => $importador->importar($roto))->toThrow(RuntimeException::class, 'Hoja «Flujorama»: falta la columna «Total pagado». Revisa que los encabezados estén en la fila 1.')
        ->and(conteos())->toBe([3, 154, 7, 3, 28]);
});

it('rechaza un archivo sin una hoja', function () {
    $roto = excelModificado(fn ($libro) => $libro->removeSheetByIndex($libro->getIndex($libro->getSheetByName('Obras'))));

    expect(fn () => app(ImportadorExcel::class)->importar($roto))->toThrow(RuntimeException::class, 'Falta la hoja «Obras».');
});

it('revierte todo si una fila tiene un dato inválido', function () {
    $importador = app(ImportadorExcel::class);
    $importador->importar(excelDeEjemplo());
    $roto = excelModificado(fn ($libro) => $libro->getSheetByName('Flujorama')->setCellValue('A50', 'OB-77'));

    expect(fn () => $importador->importar($roto))->toThrow(RuntimeException::class, 'Hoja «Flujorama», fila 50: la obra «OB-77» no está en la hoja «Obras».')
        ->and(conteos())->toBe([3, 154, 7, 3, 28]);
});

it('importa desde la consola', function () {
    $this->artisan('demo:importar', ['archivo' => excelDeEjemplo()])
        ->expectsOutputToContain('Datos importados.')
        ->assertSuccessful();

    $this->artisan('demo:importar', ['archivo' => 'no-existe.xlsx'])->assertFailed();
});

it('importa un Excel subido desde la pantalla', function () {
    $archivo = new UploadedFile(excelDeEjemplo(), 'datos.xlsx', null, null, true);

    $this->post(route('importar.store'), ['archivo' => $archivo])->assertRedirect(route('importar'));
    expect(conteos())->toBe([3, 154, 7, 3, 28]);

    $this->get(route('importar'))->assertOk();
});

it('cambia las pantallas al subir un Excel con otro monto pagado', function () {
    $modificado = excelModificado(fn ($libro) => $libro->getSheetByName('Flujorama')->setCellValue('H2', 0));

    $this->post(route('importar.store'), ['archivo' => new UploadedFile($modificado, 'x.xlsx', null, null, true)])
        ->assertSessionHasNoErrors();

    expect(Partida::where('proveedor', 'JOSÉ MANUEL GARCÍA MONDRAGÓN')->where('concepto', 'EXCAVACIONES')->whereHas('obra', fn ($q) => $q->where('clave', 'OB-01'))->value('pagado'))->toBe(0.0);
});

it('muestra el error y conserva los datos si el Excel subido es inválido', function () {
    app(ImportadorExcel::class)->importar(excelDeEjemplo());
    $roto = excelModificado(fn ($libro) => $libro->getSheetByName('Flujorama')->setCellValue('H1', 'Otra cosa'));

    $this->from(route('importar'))->post(route('importar.store'), ['archivo' => new UploadedFile($roto, 'roto.xlsx', null, null, true)])
        ->assertRedirect(route('importar'))
        ->assertSessionHasErrors(['archivo' => 'No se importó nada. Hoja «Flujorama»: falta la columna «Total pagado». Revisa que los encabezados estén en la fila 1.']);
    expect(conteos())->toBe([3, 154, 7, 3, 28]);
});

it('rechaza archivos que no son .xlsx', function () {
    $this->post(route('importar.store'), ['archivo' => UploadedFile::fake()->create('datos.csv', 10, 'text/csv')])
        ->assertSessionHasErrors(['archivo' => 'El archivo debe ser un Excel .xlsx.']);
    $this->post(route('importar.store'), [])->assertSessionHasErrors(['archivo' => 'Elige un archivo .xlsx.']);
});

it('nombra la columna del Excel cuando una celda obligatoria está vacía', function () {
    $roto = excelModificado(fn ($libro) => $libro->getSheetByName('Flujorama')->setCellValue('E10', null));

    expect(fn () => app(ImportadorExcel::class)->importar($roto))
        ->toThrow(RuntimeException::class, 'Hoja «Flujorama», fila 10: la columna «Concepto» está vacía.');
});

it('descarga el Excel de ejemplo desde la pantalla de importar', function () {
    $this->get(route('importar'))->assertSee(route('importar.ejemplo'));

    $this->get(route('importar.ejemplo'))->assertOk()
        ->assertDownload('Datos de ejemplo Flujorama.xlsx');
});

it('importa las empresas y asigna cada obra y cliente a la suya', function () {
    $conteo = app(ImportadorExcel::class)->importar(excelDeEjemplo());

    expect($conteo['Empresas'])->toBe(2)
        ->and(Obra::firstWhere('clave', 'OB-01')->empresa->nombre)->toBe('Distribuidora Castelli')
        ->and(Obra::firstWhere('clave', 'OB-02')->empresa->nombre)->toBe('Notabilia')
        ->and(Cliente::where('nombre', 'like', 'Familia Ortega%')->first()->empresa->nombre)->toBe('Notabilia')
        ->and(Empresa::firstWhere('nombre', 'Notabilia')->rfc)->toBeNull();
});

it('importa un Excel sin hoja Empresas asignando todo a la empresa de config', function () {
    $anterior = excelModificado(fn ($libro) => $libro->removeSheetByIndex($libro->getIndex($libro->getSheetByName('Empresas'))));

    app(ImportadorExcel::class)->importar($anterior);

    expect(Empresa::pluck('nombre')->all())->toBe(['Distribuidora Castelli'])
        ->and(Obra::whereNull('empresa_id')->count())->toBe(0)
        ->and(Cliente::whereNull('empresa_id')->count())->toBe(0)
        ->and(conteos())->toBe([3, 154, 7, 3, 28]);
});

it('rechaza una obra con una empresa que no está en la hoja Empresas', function () {
    $roto = excelModificado(fn ($libro) => $libro->getSheetByName('Obras')->setCellValue('U3', 'Macforza'));

    expect(fn () => app(ImportadorExcel::class)->importar($roto))
        ->toThrow(RuntimeException::class, 'Hoja «Obras», fila 3: la empresa «Macforza» no está en la hoja «Empresas».');
});

it('pide la empresa de cada obra cuando el Excel trae hoja Empresas', function () {
    $roto = excelModificado(fn ($libro) => $libro->getSheetByName('Obras')->setCellValue('U2', null));

    expect(fn () => app(ImportadorExcel::class)->importar($roto))
        ->toThrow(RuntimeException::class, 'Hoja «Obras», fila 2: la columna «Empresa» está vacía.');
});
