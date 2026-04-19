<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

class QRCodeService
{
    /**
     * Generate QR code for a plant
     *
     * @param int $plantId
     * @param string $plantName
     * @return string
     */
    public function generateForPlant(int $plantId, string $plantName): string
    {
        $url = route('plants.show', $plantId);

        $filename = 'qr-' . $plantId . '-' . time() . '.png';
        $path = 'qrcodes/' . $filename;

        // Build QR code (v6.x syntax)
        $builder = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        $result = $builder->build();

        // Save to storage
        Storage::disk('public')->put($path, $result->getString());

        return $path;
    }

    /**
     * Generate QR code as data URI for inline display
     *
     * @param int $plantId
     * @return string
     */
    public function generateDataUri(int $plantId): string
    {
        $url = route('plants.show', $plantId);

        $builder = new Builder(
            writer: new PngWriter(),
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10
        );

        $result = $builder->build();

        return $result->getDataUri();
    }
}
