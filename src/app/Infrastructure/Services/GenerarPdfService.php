<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use Dompdf\Canvas;
use Dompdf\Dompdf;
use Dompdf\FontMetrics;
use Dompdf\Options;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GenerarPdfService
{
    protected Dompdf $dompdf;

    public function __construct()
    {
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFooterLine', false);

        $this->dompdf = new Dompdf($options);
    }

    /**
     * Genera un PDF desde una vista y datos.
     *
     * @param  view-string  $vista
     * @param  array<string, mixed>  $datos
     */
    public function generar(string $vista, array $datos = [], ?string $nombreArchivo = 'documento'): StreamedResponse
    {
        $logoBase64 = '';
        $logoPath = public_path('images/logo.svg');
        $logoContent = @file_get_contents($logoPath); // el @ evita errores si el archivo no existe

        if (is_string($logoContent)) {
            $logoBase64 = 'data:image/svg+xml;base64,' . base64_encode($logoContent);
        }

        $html = View::make($vista, array_merge($datos, ['logoBase64' => $logoBase64]))->render();

        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'landscape');
        $this->dompdf->render();

        $this->dompdf->getCanvas()->page_script(function (int $pageNumber, int $pageCount, Canvas $canvas, FontMetrics $fontMetrics): void {
            $font = $fontMetrics->getFont('DejaVu Sans', 'normal');

            if ($font === null) {
                return;
            }

            $text = "Página {$pageNumber} de {$pageCount}";
            $textWidth = $fontMetrics->getTextWidth($text, $font, 9);
            $x = ($canvas->get_width() - $textWidth) / 2;
            $y = $canvas->get_height() - 28;
            $canvas->set_opacity(0.6);
            $canvas->text($x, $y, $text, $font, 9);
        });

        return response()->streamDownload(
            fn() => print ($this->dompdf->output()),
            "{$nombreArchivo}.pdf",
            ['Content-Type' => 'application/pdf'],
        );
    }
}
