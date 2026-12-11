<?php

namespace App\Services\Dashboard;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ReportPdfService
{
    /**
     * Genera y descarga un reporte PDF.
     *
     * Los datos deben llegar preparados desde DashboardService.
     * El PDF se genera en memoria y no se almacena en el servidor.
     */
    public function download(
        string $view,
        array $data,
        string $filename,
        string $orientation = 'portrait'
    ): Response {
        $pdf = Pdf::loadView($view, $data)
            ->setPaper('a4', $orientation)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'defaultFont' => 'DejaVu Sans',
                'dpi' => 96,
            ]);

        return $pdf->download($filename);
    }
}
