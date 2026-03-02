<?php

namespace App\Services;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;

class QrCodeService
{
    /**
     * Génère un QR code à partir des données de la facture
     * et retourne le contenu base64 (data URI prêt à l'emploi).
     *
     * @param  array  $data  Données à encoder (numéro, NCC, TTC, date, etc.)
     * @return string  Data URI base64 du PNG
     */
    public function genererBase64(string $texte): string
    {

        $qrCode = new QrCode(
            data: $texte,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 200,
            margin: 4,
            foregroundColor: new Color(0, 0, 0),
            backgroundColor: new Color(255, 255, 255),
        );

        $writer = new SvgWriter();
        $result = $writer->write($qrCode);

        return $result->getDataUri();
    }

    /**
     * Construit les données à encoder dans le QR pour une facture FNE.
     */
    public function urlVerification(string $numeroFacture): string
    {
        return url('/verification/' . $numeroFacture);
    }
}
