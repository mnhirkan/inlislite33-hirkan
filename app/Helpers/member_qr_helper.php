<?php

if (! function_exists('member_qrcode_datauri')) {
    /**
     * Generate QR Code (data URI) untuk nomor anggota/member no.
     */
    function member_qrcode_datauri($text)
    {
        $text = trim((string) $text);
        if ($text === '') {
            return '';
        }

        try {
            $builder = \Endroid\QrCode\Builder\Builder::create()
                ->writer(new \Endroid\QrCode\Writer\PngWriter())
                ->data($text)
                ->size(220)
                ->margin(8);

            // Kompatibel endroid v4 (class + method M()) dan v5+ (enum case)
            if (enum_exists(\Endroid\QrCode\ErrorCorrectionLevel::class)) {
                $builder->errorCorrectionLevel(\Endroid\QrCode\ErrorCorrectionLevel::Medium);
            } elseif (method_exists(\Endroid\QrCode\ErrorCorrectionLevel::class, 'M')) {
                $builder->errorCorrectionLevel(\Endroid\QrCode\ErrorCorrectionLevel::M());
            }

            return $builder->build()->getDataUri();
        } catch (\Throwable $e) {
            return '';
        }
    }
}
