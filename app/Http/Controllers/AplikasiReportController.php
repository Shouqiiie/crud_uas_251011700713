<?php

namespace App\Http\Controllers;

use App\Models\AplikasiMobile;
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
            'gdEnabled' => extension_loaded('gd'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    private function toLocalDataUri(?string $relativePath): ?string
    {
        // Dompdf memerlukan ekstensi PHP GD untuk menyematkan gambar PNG/JPEG.
        if (! extension_loaded('gd') || ! $relativePath || ! str_starts_with($relativePath, 'aplikasi/')) {
            return null;
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($relativePath)) {
            return null;
        }

        $fullPath = $disk->path($relativePath);
        $mime = mime_content_type($fullPath) ?: 'image/png';
        if (! in_array($mime, ['image/png', 'image/jpeg'], true)) {
            return null;
        }

        $bytes = @file_get_contents($fullPath);
        if ($bytes === false) {
            return null;
        }

        return 'data:'.$mime.';base64,'.base64_encode($bytes);
    }
}
