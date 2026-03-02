<?php

namespace App\Services;

/**
 * Calculs monétaires FNE (utilise bcmath pour la précision).
 * Toutes les valeurs en entrée/sortie sont des strings ou des tableaux.
 */
class FactureCalculService
{
    private const SCALE = 4;

    /**
     * Calcule les totaux d'une ligne article.
     *
     * @param  array  $article  {quantite, prix_unitaire_ht, remise_article_pct, taux_tva_valeur, autres_taxes:[{taux}]}
     * @return array  {total_hors_tva, montant_tva, montant_autres_taxes}
     */
    public function calculerLigne(array $article): array
    {
        $quantite   = (string) ($article['quantite'] ?? '0');
        $puHt       = (string) ($article['prix_unitaire_ht'] ?? '0');
        $remisePct  = (string) ($article['remise_article_pct'] ?? '0');
        $tauxTva    = (string) ($article['taux_tva_valeur'] ?? '0');
        $autresTaxes = $article['autres_taxes'] ?? [];

        // total_hors_tva = quantite × pu_ht × (1 - remise% / 100)
        $facteurRemise  = bcsub('1', bcdiv($remisePct, '100', self::SCALE), self::SCALE);
        $totalHorsTva   = bcmul(bcmul($quantite, $puHt, self::SCALE), $facteurRemise, self::SCALE);

        // montant_tva = total_hors_tva × (taux_tva / 100)
        $montantTva = bcmul($totalHorsTva, bcdiv($tauxTva, '100', self::SCALE), self::SCALE);

        // montant_autres_taxes = sum des taxes × total_hors_tva (before remise globale)
        $montantAutresTaxes = '0';
        foreach ($autresTaxes as $taxe) {
            $taux = (string) ($taxe['taux'] ?? '0');
            $montantAutresTaxes = bcadd(
                $montantAutresTaxes,
                bcmul($totalHorsTva, bcdiv($taux, '100', self::SCALE), self::SCALE),
                self::SCALE
            );
        }

        return [
            'total_hors_tva'       => $totalHorsTva,
            'montant_tva'          => $montantTva,
            'montant_autres_taxes' => $montantAutresTaxes,
        ];
    }

    /**
     * Calcule les totaux globaux de la facture.
     *
     * @param  array  $articles        Liste des articles avec leurs totaux de ligne
     * @param  string $remiseGlobalePct  Remise globale en %
     * @param  array  $taxesSurTtc       [{nom, taux}]
     * @return array  {total_ht, montant_remise, total_tva, total_autres_taxes, total_ttc, net_a_payer}
     */
    public function calculerTotaux(array $articles, string $remiseGlobalePct = '0', array $taxesSurTtc = []): array
    {
        $totalHt       = '0';
        $sommesTva     = '0';

        foreach ($articles as $art) {
            $totalHt   = bcadd($totalHt, (string) ($art['total_hors_tva'] ?? '0'), self::SCALE);
            $sommesTva = bcadd($sommesTva, (string) ($art['montant_tva'] ?? '0'), self::SCALE);
        }

        // montant_remise = total_ht × (remise_globale% / 100)
        $montantRemise = bcmul($totalHt, bcdiv($remiseGlobalePct, '100', self::SCALE), self::SCALE);

        // total_ht_apres_remise
        $totalHtApres = bcsub($totalHt, $montantRemise, self::SCALE);

        // total_tva après remise globale
        $facteurRemise = bcsub('1', bcdiv($remiseGlobalePct, '100', self::SCALE), self::SCALE);
        $totalTva = bcmul($sommesTva, $facteurRemise, self::SCALE);

        // total_ttc = total_ht_apres + total_tva
        $totalTtc = bcadd($totalHtApres, $totalTva, self::SCALE);

        // taxes_sur_ttc
        $totalAutresTaxes = '0';
        foreach ($taxesSurTtc as $taxe) {
            $taux = (string) ($taxe['taux'] ?? '0');
            $totalAutresTaxes = bcadd(
                $totalAutresTaxes,
                bcmul($totalTtc, bcdiv($taux, '100', self::SCALE), self::SCALE),
                self::SCALE
            );
        }

        // net_a_payer = total_ttc + taxes_sur_ttc
        $netAPayer = bcadd($totalTtc, $totalAutresTaxes, self::SCALE);

        return [
            'total_ht'           => $totalHt,
            'montant_remise'     => $montantRemise,
            'total_tva'          => $totalTva,
            'total_autres_taxes' => $totalAutresTaxes,
            'total_ttc'          => $totalTtc,
            'net_a_payer'        => $netAPayer,
        ];
    }

    /**
     * Retourne le taux TVA en % correspondant au type.
     */
    public static function tauxTvaParType(string $type): string
    {
        return match ($type) {
            'tva_reduite'  => '9',
            'tva_normale'  => '18',
            default        => '0',
        };
    }
}
