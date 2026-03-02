<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Facture;
use App\Models\FactureArticle;
use App\Models\Parametre;
use App\Services\FactureCalculService;
use App\Services\FactureNumeroService;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class FactureController extends Controller
{
    public function __construct(
        private FactureCalculService $calcul,
        private FactureNumeroService $numero,
        private QrCodeService $qrCode,
    ) {}

    // ─── Liste ───────────────────────────────────────────────────────────────

    public function index(): Response
    {
        $factures = Facture::where('user_id', auth()->id())
            ->with('client')
            ->orderByDesc('created_at')
            ->paginate(20);

        return Inertia::render('Facturation/Index', [
            'factures' => $factures,
        ]);
    }

    // ─── Création ────────────────────────────────────────────────────────────

    public function create(): Response
    {
        $parametre = Parametre::where('user_id', auth()->id())->first();
        $apercu    = $parametre ? $this->numero->apercu($parametre, 'vente') : null;

        return Inertia::render('Facturation/Create', [
            'apercu_numero' => $apercu,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validerBrouillon($request);

        $facture = DB::transaction(function () use ($data) {
            $facture = Facture::create(array_merge(
                $data['facture'],
                ['user_id' => auth()->id(), 'statut' => 'brouillon']
            ));

            $this->sauvegarderArticles($facture, $data['articles']);

            return $facture;
        });

        return redirect()->route('factures.edit', $facture)
            ->with('success', 'Brouillon sauvegardé.');
    }

    // ─── Affichage ───────────────────────────────────────────────────────────

    public function show(Facture $facture): Response
    {
        $this->authorize($facture);

        $facture->load('articles', 'client');

        return Inertia::render('Facturation/Show', [
            'facture' => $facture,
        ]);
    }

    // ─── Modification ────────────────────────────────────────────────────────

    public function edit(Facture $facture): Response
    {
        $this->authorize($facture);
        abort_if($facture->statut === 'genere', 403, 'Une facture générée ne peut pas être modifiée.');

        $facture->load('articles');

        $parametre = Parametre::where('user_id', auth()->id())->first();
        $apercu    = $parametre ? $this->numero->apercu($parametre, $facture->type_facture) : null;

        return Inertia::render('Facturation/Edit', [
            'facture'        => $facture,
            'apercu_numero'  => $apercu,
        ]);
    }

    public function update(Request $request, Facture $facture): RedirectResponse
    {
        $this->authorize($facture);
        abort_if($facture->statut === 'genere', 403);

        $data = $this->validerBrouillon($request);

        DB::transaction(function () use ($facture, $data) {
            $facture->update($data['facture']);
            $facture->articles()->delete();
            $this->sauvegarderArticles($facture, $data['articles']);
        });

        return redirect()->route('factures.edit', $facture)
            ->with('success', 'Brouillon mis à jour.');
    }

    // ─── Génération ──────────────────────────────────────────────────────────

    public function generer(Facture $facture): RedirectResponse
    {
        $this->authorize($facture);
        abort_if($facture->statut !== 'brouillon', 403, 'Seul un brouillon peut être généré.');
        abort_if($facture->articles()->count() === 0, 422, 'La facture doit avoir au moins un article.');

        DB::transaction(function () use ($facture) {
            // Lock sur parametres pour séquentialité
            $parametre = Parametre::where('user_id', auth()->id())->lockForUpdate()->first();
            abort_if(!$parametre, 422, 'Paramètres entreprise manquants.');

            $numeroFacture = $this->numero->generer($parametre, $facture->type_facture);

            // QR code — encode uniquement l'URL de vérification
            $qrBase64 = $this->qrCode->genererBase64(
                $this->qrCode->urlVerification($numeroFacture)
            );

            $facture->update([
                'numero_facture' => $numeroFacture,
                'statut'         => 'genere',
                'qr_code_data'   => $qrBase64,
            ]);
        });

        return redirect()->route('factures.show', $facture)
            ->with('success', "Facture {$facture->fresh()->numero_facture} générée.");
    }

    // ─── Avoir ───────────────────────────────────────────────────────────────

    public function creerAvoir(Facture $factureOriginale): RedirectResponse
    {
        $this->authorize($factureOriginale);
        abort_if($factureOriginale->statut !== 'genere', 403, 'Un avoir ne peut être créé que depuis une facture générée.');

        $avoir = DB::transaction(function () use ($factureOriginale) {
            $factureOriginale->load('articles');

            $avoir = Facture::create([
                'user_id'             => auth()->id(),
                'client_id'           => $factureOriginale->client_id,
                'type_facture'        => 'avoir',
                'mode_paiement'       => $factureOriginale->mode_paiement,
                'type_facturation'    => $factureOriginale->type_facturation,
                'client_nom'          => $factureOriginale->client_nom,
                'client_telephone'    => $factureOriginale->client_telephone,
                'client_email'        => $factureOriginale->client_email,
                'client_ncc'          => $factureOriginale->client_ncc,
                'message_commercial'  => $factureOriginale->message_commercial,
                'pied_de_page'        => $factureOriginale->pied_de_page,
                'remise_globale_pct'  => $factureOriginale->remise_globale_pct,
                'taxes_sur_ttc'       => $factureOriginale->taxes_sur_ttc,
                'total_ht'            => $factureOriginale->total_ht,
                'montant_remise'      => $factureOriginale->montant_remise,
                'total_tva'           => $factureOriginale->total_tva,
                'total_autres_taxes'  => $factureOriginale->total_autres_taxes,
                'total_ttc'           => $factureOriginale->total_ttc,
                'net_a_payer'         => $factureOriginale->net_a_payer,
                'statut'              => 'brouillon',
                'facture_originale_id' => $factureOriginale->id,
            ]);

            // Copier les articles
            foreach ($factureOriginale->articles as $art) {
                FactureArticle::create(array_merge(
                    $art->only([
                        'ordre', 'reference', 'designation', 'unite', 'quantite',
                        'prix_unitaire_ht', 'remise_article_pct', 'taux_tva_type',
                        'taux_tva_valeur', 'autres_taxes', 'total_hors_tva',
                        'montant_tva', 'montant_autres_taxes',
                    ]),
                    ['facture_id' => $avoir->id]
                ));
            }

            return $avoir;
        });

        return redirect()->route('factures.edit', $avoir)
            ->with('success', 'Brouillon d\'avoir créé. Modifiez les quantités puis générez.');
    }

    // ─── PDF ─────────────────────────────────────────────────────────────────

    public function pdf(Facture $facture): HttpResponse
    {
        $this->authorize($facture);

        $facture->load('articles');
        $parametre = Parametre::where('user_id', auth()->id())->first();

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

        // Résumé TVA groupé par type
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

        $nom = 'facture_' . ($facture->numero_facture ?? $facture->id) . '.pdf';

        return request()->boolean('dl')
            ? $pdf->download($nom)
            : $pdf->stream($nom);
    }

    // ─── Annulation ──────────────────────────────────────────────────────────

    public function annuler(Facture $facture): RedirectResponse
    {
        $this->authorize($facture);
        abort_if($facture->statut === 'annule', 403, 'Déjà annulée.');

        $facture->update(['statut' => 'annule']);

        return redirect()->route('factures.index')
            ->with('success', 'Facture annulée.');
    }

    // ─── Helpers privés ──────────────────────────────────────────────────────

    private function authorize(Facture $facture): void
    {
        abort_if($facture->user_id !== auth()->id(), 403);
    }

    private function validerBrouillon(Request $request): array
    {
        $validated = $request->validate([
            'client_id'          => 'nullable|exists:clients,id',
            'type_facture'       => 'required|in:vente,proforma,bordereau,avoir',
            'mode_paiement'      => 'required|in:carte_bancaire,cheque,especes,mobile_money,virement,a_terme',
            'type_facturation'   => 'required|in:B2B,B2C,B2F,B2G',
            'depuis_recu'        => 'boolean',
            'numero_recu'        => 'nullable|string|max:50',
            'client_nom'         => 'nullable|string|max:255',
            'client_telephone'   => 'nullable|string|max:50',
            'client_email'       => 'nullable|email|max:255',
            'client_ncc'         => 'nullable|string|max:20',
            'message_commercial' => 'nullable|string',
            'pied_de_page'       => 'nullable|string',
            'remise_globale_pct' => 'numeric|min:0|max:100',
            'taxes_sur_ttc'      => 'nullable|array',
            'taxes_sur_ttc.*.nom'  => 'required_with:taxes_sur_ttc|string',
            'taxes_sur_ttc.*.taux' => 'required_with:taxes_sur_ttc|numeric|min:0',
            'articles'           => 'required|array|min:1',
            'articles.*.ordre'            => 'integer|min:1',
            'articles.*.reference'        => 'nullable|string|max:50',
            'articles.*.designation'      => 'required|string|max:255',
            'articles.*.unite'            => 'nullable|string|max:20',
            'articles.*.quantite'         => 'required|numeric|min:0.0001',
            'articles.*.prix_unitaire_ht' => 'required|numeric|min:0',
            'articles.*.remise_article_pct' => 'numeric|min:0|max:100',
            'articles.*.taux_tva_type'    => 'required|in:tva_exo_export,tva_exoneree_legale,tva_reduite,tva_normale,tva_exoneree_conv',
            'articles.*.taux_tva_valeur'  => 'numeric|min:0',
            'articles.*.autres_taxes'     => 'nullable|array',
        ]);

        $articlesRaw = $validated['articles'] ?? [];
        $articlesCalc = [];

        foreach ($articlesRaw as $i => $art) {
            $art['taux_tva_valeur'] = FactureCalculService::tauxTvaParType($art['taux_tva_type'] ?? '');
            $ligneCalc = $this->calcul->calculerLigne($art);
            $articlesCalc[] = array_merge($art, $ligneCalc, ['ordre' => $i + 1]);
        }

        $remise = (string) ($validated['remise_globale_pct'] ?? 0);
        $taxesTtc = $validated['taxes_sur_ttc'] ?? [];
        $totaux = $this->calcul->calculerTotaux($articlesCalc, $remise, $taxesTtc);

        $factureData = array_merge(
            array_diff_key($validated, ['articles' => null]),
            $totaux
        );

        return [
            'facture'  => $factureData,
            'articles' => $articlesCalc,
        ];
    }

    private function sauvegarderArticles(Facture $facture, array $articles): void
    {
        foreach ($articles as $art) {
            FactureArticle::create(array_merge(
                $art,
                ['facture_id' => $facture->id]
            ));
        }
    }
}
