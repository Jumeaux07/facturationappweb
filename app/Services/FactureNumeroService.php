<?php

namespace App\Services;

use App\Models\Parametre;

class FactureNumeroService
{
    /**
     * Génère le prochain numéro de facture et incrémente le compteur.
     * Doit être appelé à l'intérieur d'une transaction DB avec lockForUpdate sur parametres.
     *
     * Format :
     *   Vente     → {NCC}{AA}{SSSSSSSSS}        ex: 9500015F25000000071
     *   Proforma  → P{NCC}{AA}{SSSSSSSSS}
     *   Avoir     → A{NCC}{AA}{SSSSSSSSS}
     *   Bordereau → B{NCC}{AA}{SSSSSSSSS}
     */
    public function generer(Parametre $parametre, string $typeFacture): string
    {
        $prochain = $parametre->compteur_facture + 1;

        $parametre->compteur_facture = $prochain;
        $parametre->save();

        $ncc       = $parametre->ncc;
        $annee     = date('y'); // 2 chiffres
        $sequence  = str_pad((string) $prochain, 9, '0', STR_PAD_LEFT);

        $base = $ncc . $annee . $sequence;

        return match ($typeFacture) {
            'proforma'  => 'P' . $base,
            'avoir'     => 'A' . $base,
            'bordereau' => 'B' . $base,
            default     => $base, // vente
        };
    }

    /**
     * Prévisualise le prochain numéro sans modifier le compteur.
     */
    public function apercu(Parametre $parametre, string $typeFacture): string
    {
        $prochain  = $parametre->compteur_facture + 1;
        $ncc       = $parametre->ncc;
        $annee     = date('y');
        $sequence  = str_pad((string) $prochain, 9, '0', STR_PAD_LEFT);

        $base = $ncc . $annee . $sequence;

        return match ($typeFacture) {
            'proforma'  => 'P' . $base,
            'avoir'     => 'A' . $base,
            'bordereau' => 'B' . $base,
            default     => $base,
        };
    }
}
