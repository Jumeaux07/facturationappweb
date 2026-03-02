<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class VerificationController extends Controller
{
    public function show(string $ref)
    {
        $facture = Facture::where('numero_facture', $ref)
            ->where('statut', 'genere')
            ->firstOrFail();

        $hash = md5($facture->numero_facture . $facture->created_at->timestamp);
        $idVerification = strtoupper(implode('-', [
            substr($hash, 0, 8),
            substr($hash, 8, 4),
            substr($hash, 12, 4),
            substr($hash, 16, 4),
            substr($hash, 20, 12),
        ]));

        return view('verification.show', compact('facture', 'idVerification'));
    }

    public function pdf(string $ref): HttpResponse
    {
        $facture = Facture::where('numero_facture', $ref)
            ->where('statut', 'genere')
            ->with('articles', 'user.parametre')
            ->firstOrFail();

        $parametre = $facture->user->parametre;

        $abrevTva = [
            'tva_exo_export'      => 'TVAexp',
            'tva_exoneree_legale' => 'TVAD',
            'tva_reduite'         => 'TVAr',
            'tva_normale'         => 'TVA',
            'tva_exoneree_conv'   => 'TVAconv',
        ];

        $typeLabel = match ($facture->type_facture) {
            'proforma'  => 'Facture Proforma',
            'avoir'     => "Facture d'Avoir",
            'bordereau' => "Bordereau d'Achat",
            default     => 'Facture de vente',
        };

        $modePaiement = match ($facture->mode_paiement) {
            'carte_bancaire' => 'Carte bancaire',
            'cheque'         => 'Chèque',
            'mobile_money'   => 'Mobile Money',
            'virement'       => 'Virement',
            'a_terme'        => 'À terme',
            default          => 'Espèces',
        };

        $groupes = [];
        foreach ($facture->articles as $art) {
            $type = $art->taux_tva_type;
            if (!isset($groupes[$type])) {
                $groupes[$type] = ['type' => $type, 'taux' => (float) $art->taux_tva_valeur, 'sousTotal' => 0, 'totalTaxes' => 0];
            }
            $groupes[$type]['sousTotal']  += (float) $art->total_hors_tva;
            $groupes[$type]['totalTaxes'] += (float) $art->montant_tva;
        }

        $categoriesTva = [
            'tva_exo_export'      => fn($t) => "TVA exo. export - Exonéré Export " . number_format($t, 2, ',', '') . "% - A",
            'tva_normale'         => fn($t) => "TVA normale " . number_format($t, 2, ',', '') . "% - B",
            'tva_reduite'         => fn($t) => "TVA réduite " . number_format($t, 2, ',', '') . "% - C",
            'tva_exoneree_legale' => fn($t) => "TVA exo.lég - Pas de TVA sur HT " . number_format($t, 2, ',', '') . "% - D",
            'tva_exoneree_conv'   => fn($t) => "TVA exo. conv - Pas de TVA sur HT " . number_format($t, 2, ',', '') . "% - E",
        ];

        $resumeTva = array_map(function ($g) use ($categoriesTva) {
            $fn = $categoriesTva[$g['type']] ?? fn($t) => $g['type'];
            return array_merge($g, ['categorie' => $fn($g['taux'])]);
        }, array_values($groupes));

        $pdf = Pdf::loadView('factures.pdf', compact(
            'facture', 'parametre', 'abrevTva',
            'typeLabel', 'modePaiement', 'resumeTva'
        ))->setPaper('a4', 'portrait');

        $nom = 'facture_' . $facture->numero_facture . '.pdf';

        return $pdf->download($nom);
    }
}
