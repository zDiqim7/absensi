<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    public function generateInlineSvg(string $value, int $size = 280, int $margin = 4): string
    {
        $svg = @(QrCode::format('svg')
            ->size($size)
            ->margin($margin)
            ->generate($value));

        return preg_replace('/^\s*<\?xml[^?]*\?>\s*/i', '', (string) $svg) ?? '';
    }
}
