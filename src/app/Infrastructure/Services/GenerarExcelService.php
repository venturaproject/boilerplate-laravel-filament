<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Facades\Excel;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GenerarExcelService
{
    /**
     * Genera un archivo Excel y lo descarga al navegador.
     */
    public function descargar(Export $export, string $nombreArchivo = 'export.xlsx'): BinaryFileResponse
    {
        return Excel::download($export, $nombreArchivo);
    }

    /**
     * Guarda el archivo en disco (por ejemplo para almacenarlo o enviarlo por email).
     */
    public function guardar(Export $export, string $rutaCompleta): string
    {
        Excel::store($export, $rutaCompleta);

        return $rutaCompleta;
    }

    /**
     * Genera el archivo Excel en memoria y devuelve su contenido como string binario.
     */
    public function generarEnMemoria(Export $export, string $nombreArchivo = 'export.xlsx'): string
    {
        $tempPath = 'temp/' . $nombreArchivo;

        Excel::store($export, $tempPath, 'local');

        $contenido = Storage::disk('local')->get($tempPath);

        Storage::disk('local')->delete($tempPath);

        if ($contenido === null) {
            throw new RuntimeException("No se pudo generar el archivo Excel en memoria: {$tempPath}");
        }

        return $contenido;
    }
}
