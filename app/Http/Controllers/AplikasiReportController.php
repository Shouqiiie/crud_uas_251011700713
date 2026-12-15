<?php

namespace App\Http\Controllers;

use App\Models\AplikasiMobile;
use App\Pdf\PngCanvas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class AplikasiReportController extends Controller
{
    public function exportPdf(): Response
    {
        $items = AplikasiMobile::orderBy('id_aplikasi')->get()->map(function (AplikasiMobile $app) {
            $app->pdf_image_data_uri = $this->toLocalDataUri($app->gambar);

            return $app;
        });

        $generatedAt = now('Asia/Jakarta');
        $filename = 'laporan-aplikasi-mobile-'.$generatedAt->format('Ymd-His').'.pdf';

        $pdf = Pdf::loadView('reports.aplikasi', [
            'aplikasi' => $items,
            'generatedAt' => $generatedAt,
            'totalData' => $items->count(),
            'mahasiswaNama' => 'Muhammad Shouqi',
            'mahasiswaNim' => '251011700713',
        ])->setPaper('a4', 'landscape');

        if (! extension_loaded('gd')) {
            $dompdf = $pdf->getDomPDF();
            $canvas = new PngCanvas(paper: $dompdf->getPaperSize(), dompdf: $dompdf);
            $dompdf->setCanvas($canvas);
            $dompdf->getFontMetrics()->setCanvas($canvas);
        }

        return $pdf->download($filename);
    }

    private function toLocalDataUri(?string $relativePath): ?string
    {
        if (! $relativePath || ! str_starts_with($relativePath, 'aplikasi/')) {
            return null;
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($relativePath)) {
            return null;
        }

        $fullPath = $disk->path($relativePath);
        $bytes = @file_get_contents($fullPath);
        if ($bytes === false) {
            return null;
        }

        $mime = @getimagesizefromstring($bytes)['mime'] ?? null;
        if (! in_array($mime, ['image/png', 'image/jpeg'], true)) {
            return null;
        }

        return 'data:'.$mime.';base64,'.base64_encode($bytes);
    }
}
