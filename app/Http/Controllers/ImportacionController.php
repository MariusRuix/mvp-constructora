<?php

namespace App\Http\Controllers;

use App\Services\ImportadorExcel;
use Illuminate\Http\Request;

class ImportacionController extends Controller
{
    public function create()
    {
        return view('importar');
    }

    public function ejemplo()
    {
        return response()->download(base_path('datos-ejemplo/Datos de ejemplo Flujorama.xlsx'));
    }

    public function store(Request $request, ImportadorExcel $importador)
    {
        $request->validate(
            ['archivo' => ['required', 'file', 'mimes:xlsx', 'max:10240']],
            [
                'archivo.required' => 'Elige un archivo .xlsx.',
                'archivo.mimes' => 'El archivo debe ser un Excel .xlsx.',
                'archivo.max' => 'El archivo pesa más de 10 MB.',
            ],
        );

        try {
            $conteo = $importador->importar($request->file('archivo')->getRealPath());
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['archivo' => 'No se importó nada. '.$e->getMessage()]);
        }

        return redirect()->route('importar')->with('conteo', $conteo);
    }
}
