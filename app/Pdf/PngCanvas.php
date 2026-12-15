<?php

namespace App\Pdf;

use Dompdf\Adapter\CPDF;
use Dompdf\Helpers;

/**
 * CPDF can embed PNG buffers directly, but its file loader requires GD.
 * Only used for the local application report on systems without GD.
 */
final class PngCanvas extends CPDF
{
    public function image($img, $x, $y, $w, $h, $resolution = 'normal')
    {
        [, , $type] = Helpers::dompdf_getimagesize($img, $this->get_dompdf()->getHttpContext());
        if ($type !== 'png') {
            parent::image($img, $x, $y, $w, $h, $resolution);

            return;
        }

        $planes = $this->pngPlanes((string) @file_get_contents($img));
        if ($planes === null) {
            $this->text($x, $y, 'N/A', $this->get_dompdf()->getFontMetrics()->getFont('Helvetica'), 8);

            return;
        }

        [$color, $alpha] = $planes;
        $bottom = $this->y($y) - $h;
        // CPDF links the color image to the immediately preceding soft mask.
        if ($alpha !== null) {
            $this->_pdf->addPngFromBuf($alpha, $img.'-alpha', $x, $bottom, $w, $h, true);
        }
        $this->_pdf->addPngFromBuf($color, $img, $x, $bottom, $w, $h, false, $alpha !== null);
    }

    /** @return array{string, ?string}|null Color PNG and optional grayscale alpha mask. */
    private function pngPlanes(string $png): ?array
    {
        if (strlen($png) < 33 || substr($png, 8, 8) !== "\0\0\0\rIHDR") {
            return null;
        }

        $header = unpack('Nwidth/Nheight/Cdepth/Ctype/Ccompression/Cfilter/Cinterlace', $png, 16);
        if ($header['depth'] > 8 || $header['interlace'] !== 0 || $header['compression'] || $header['filter']) {
            return null;
        }

        $compressed = '';
        for ($i = 33; $i + 12 <= strlen($png); $i += 12 + $length) {
            $length = unpack('N', $png, $i)[1];
            if ($length > strlen($png) - $i - 12) {
                return null;
            }
            $chunk = substr($png, $i + 4, 4);
            if ($chunk === 'IDAT') {
                $compressed .= substr($png, $i + 8, $length);
            } elseif ($chunk === 'IEND') {
                break;
            }
        }
        if ($compressed === '' || $i + 12 !== strlen($png) || $chunk !== 'IEND') {
            return null;
        }

        $type = $header['type'];
        if (in_array($type, [0, 2, 3], true)) {
            return [$png, null];
        }
        if (! in_array($type, [4, 6], true) || $header['depth'] !== 8) {
            return null;
        }

        $channels = $type === 6 ? 4 : 2;
        $stride = 1 + $header['width'] * $channels;
        $size = $stride * $header['height'];
        // Bound decompression even for a small, highly compressed upload.
        if ($size < 1 || $size > 32 * 1024 * 1024) {
            return null;
        }

        $rows = @gzuncompress($compressed, $size);
        if ($rows === false || strlen($rows) !== $size) {
            return null;
        }

        // PNG filters operate per channel. Preserve each row's filter byte in both planes.
        $color = $alpha = '';
        for ($row = 0; $row < $size; $row += $stride) {
            $color .= $rows[$row];
            $alpha .= $rows[$row];
            for ($p = $row + 1; $p < $row + $stride; $p += $channels) {
                $color .= substr($rows, $p, $channels - 1);
                $alpha .= $rows[$p + $channels - 1];
            }
        }

        $dimensions = substr($png, 16, 8);

        return [
            $this->makePng($dimensions, $type === 6 ? 2 : 0, $color),
            $this->makePng($dimensions, 0, $alpha),
        ];
    }

    private function makePng(string $dimensions, int $type, string $rows): string
    {
        $chunk = static fn (string $name, string $data): string => pack('N', strlen($data)).$name.$data.hash('crc32b', $name.$data, true);

        return "\x89PNG\r\n\x1a\n"
            .$chunk('IHDR', $dimensions."\x08".chr($type)."\0\0\0")
            .$chunk('IDAT', gzcompress($rows))
            .$chunk('IEND', '');
    }
}
