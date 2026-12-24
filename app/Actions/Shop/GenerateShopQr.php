<?php

namespace App\Actions\Shop;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class GenerateShopQr
{
    public function svg(string $content): string
    {
        $renderer = new ImageRenderer(new RendererStyle(320, 4), new SvgImageBackEnd());

        return (new Writer($renderer))->writeString($content);
    }

    public function png(string $content): string
    {
        $qr = Encoder::encode($content, ErrorCorrectionLevel::L());
        $matrix = $qr->getMatrix();
        $modules = $matrix->getWidth();
        $margin = 4;
        $scale = 8;
        $size = ($modules + ($margin * 2)) * $scale;

        $raw = '';
        for ($y = 0; $y < $size; $y++) {
            $raw .= "\0";
            $moduleY = intdiv($y, $scale) - $margin;
            for ($x = 0; $x < $size; $x++) {
                $moduleX = intdiv($x, $scale) - $margin;
                $black = $moduleX >= 0 && $moduleX < $modules
                    && $moduleY >= 0 && $moduleY < $modules
                    && $matrix->get($moduleX, $moduleY) === 1;
                $raw .= $black ? "\0\0\0" : "\xff\xff\xff";
            }
        }

        $png = "\x89PNG\r\n\x1a\n";
        $png .= $this->chunk('IHDR', pack('NNCCCCC', $size, $size, 8, 2, 0, 0, 0));
        $png .= $this->chunk('IDAT', gzcompress($raw));
        $png .= $this->chunk('IEND', '');

        return $png;
    }

    private function chunk(string $type, string $data): string
    {
        return pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
    }
}
