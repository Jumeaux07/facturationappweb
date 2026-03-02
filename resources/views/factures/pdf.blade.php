<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9px;
            color: #000;
        }

        .page {
            padding: 20px;
        }

        /* ===============================
   SECTION 1
================================ */
        .section1 {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            margin-top: 20px;
            margin-left: 8px;
        }

        .section1 td {
            vertical-align: top;
        }

        /* Bloc entreprise */
        .box-entreprise {
            border: 1px solid #000;
            border-radius: 6px;
            padding: 8px 10px;
            width: 85%;

            line-height: 1;
        }

        .box-entreprise .nom {
            font-size: 15px;
            margin-bottom: 4px;
        }

        .box-entreprise .ligne {
            font-size: 15px;
        }

        /* Colonne droite */
        .col-right {
            width: 40%;
            text-align: right;
        }


        .logo-wrap img {
            height: 100px;
            margin-bottom: 5px;
        }

        .titre-facture {
            font-size: 12px;
            text-align: right;
            margin-bottom: 6px;
        }

        /* QR + FNE */
        .qr {
            width: 80px;
            height: 80px;
        }

        .qr-row {
            width: 100%;
            margin-top: 5px;
        }

        /* ===============================
   SECTION 2
================================ */
        .section2 {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .section2 td {
            vertical-align: top;
        }

        .col-details {
            margin-top: 10px;
            width: 60%;
            line-height: 1.5;
            font-size: 13px;
        }

        .col-details .lbl {
            font-weight: bold;
        }

        .col-client {
            width: 40%;
            line-height: 1.8;
        }

        .client-titre {
            margin-bottom: 4px;
        }

        /* ===============================
   TABLE ARTICLES
================================ */
        .table-articles {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .table-articles th {

            border: 1px solid #111;
            padding: 5px;
            font-weight: bold;
            text-align: left;
        }

        .table-articles th.r {
            text-align: right;
        }

        .table-articles th.c {
            text-align: center;
        }

        .table-articles td {
            border: 1px solid #111;
            padding: 4px;
        }

        .totaux td {
            border: 1px solid #111;
            padding: 5px;
        }


        .label-total {
            text-align: right;
            font-weight: bold;
        }

        .bold {
            font-weight: bold;
        }

        .final td {
            background: #eee;
        }

        .r {
            text-align: right;
        }

        .c {
            text-align: center;
        }

        /* Bloc totaux */
        .total-box {
            width: 40%;
            margin-left: auto;
            margin-top: 5px;
            border-collapse: collapse;
        }

        .total-box td {
            border: 1px solid #888;
            padding: 4px;
            text-align: right;
        }

        .total-box .bold {
            font-weight: bold;
        }

        .total-box .payer {
            background: #eee;
            font-weight: bold;
            border: 1px solid #000;
        }

        /* ===============================
   RESUME TVA
================================ */
        .resume-titre {
            font-weight: bold;
            font-size: 9px;
            margin: 10px 0 4px;
        }

        .table-resume {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .table-resume th {
            background: transparent;
            border: 1px solid #111;
            padding: 4px;
            text-align: left;
        }

        .table-resume td {
            border: 1px solid #aaa;
            padding: 4px;
        }

        .table-resume .r {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="page">

        <!-- ================= SECTION 1 ================= -->
        <table class="section1">
            <tr>
                <td>

                    <div class="box-entreprise">
                        <div class="nom">{{ $parametre->raison_sociale }}</div>
                        <div class="ligne">NCC : {{ $parametre->ncc }}</div>
                        @if ($parametre->regime_imposition)
                            <div class="ligne">Régime d'imposition : {{ $parametre->regime_imposition }}</div>
                        @endif
                        @if ($parametre->centre_impots)
                            <div class="ligne">Centre des impôts : 892 {{ $parametre->centre_impots }}</div>
                        @endif
                    </div>

                    <div class="col-details">

                        @if ($parametre->rccm)
                            <div>RCCM : {{ $parametre->rccm }}</div>
                        @endif

                        @if ($parametre->references_bancaires)
                            <div>Références bancaires : {{ $parametre->references_bancaires }}</div>
                        @endif

                        @if ($parametre->etablissement)
                            <div>Établissement : {{ $parametre->etablissement }}</div>
                        @endif

                        @if ($parametre->adresse)
                            <div>Adresse : {{ $parametre->adresse }}</div>
                        @endif

                        @if ($parametre->telephone)
                            <div>N° Tel : {{ $parametre->telephone }}</div>
                        @endif

                        @if ($parametre->email)
                            <div>Mail : {{ $parametre->email }}</div>
                        @endif

                        @if ($parametre->nom_vendeur)
                            <div>Nom du vendeur : {{ $parametre->nom_vendeur }}</div>
                        @endif

                        @if ($parametre->nom_pdv)
                            <div>Nom de PDV : {{ $parametre->nom_pdv }}</div>
                        @endif

                        <div>Date et heure : {{ $facture->created_at->format('d/m/Y H:i:s') }}</div>
                        <div>Mode de paiement : {{ $modePaiement }}</div>

                    </div>

                </td>

                <td class="col-right">

                    <div class="logo-wrap" style="text-align:center;">
                        @if ($parametre->logo_path && file_exists(storage_path('app/public/' . $parametre->logo_path)))
                            <img src="{{ storage_path('app/public/' . $parametre->logo_path) }}">
                        @else
                            <img src="{{ public_path('images/logocefir.jpeg') }}">
                        @endif
                    </div>

                    <div class="titre-facture">
                        {{ $typeLabel }} N° {{ $facture->numero_facture }}
                    </div>

                    <table class="qr-row">
                        <tr>
                            <td style="text-align:left;  ">
                                @if ($facture->qr_code_data)
                                    <img class="qr" src="{{ $facture->qr_code_data }}"
                                        style="height:100px;width:100px;">
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <img src="{{ public_path('images/cdilogo.jpg') }}" style="height:100px;">
                            </td>
                        </tr>
                    </table>
                    <div class="" style="text-align: left; ">
                        <div style="font-size: 12px;" class="client-titre">Client</div>
                        <div style="font-size: 12px;"><span class="lbl">Nom :</span> {{ $facture->client_nom }}
                        </div>
                        <div style="font-size: 12px;"><span class="lbl">Adresse :</span>
                            {{ $facture->client_telephone ?? '' }}</div>
                        <div style="font-size: 12px;"><span class="lbl">NCC :</span>
                            {{ $facture->client_ncc ?? '' }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <!-- ================= SECTION 2 ================= -->


        <!-- ================= ARTICLES ================= -->
        <table class="table-articles">
            <thead>
                <tr>
                    <th>Réf</th>
                    <th>Désignation</th>
                    <th class="r">P.U HT</th>
                    <th class="r">Qté</th>
                    <th class="c">Unité</th>
                    <th class="c">Taxes (%)</th>
                    <th class="r">Rem. (%)</th>
                    <th class="r">Montant HT</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($facture->articles as $art)
                    <tr>
                        <td>{{ $art->reference }}</td>
                        <td>{{ $art->designation }}</td>
                        <td class="r">{{ number_format($art->prix_unitaire_ht, 0, ',', ' ') }}</td>
                        <td class="r">{{ rtrim(rtrim(number_format($art->quantite, 2, ',', ''), '0'), ',') }}</td>
                        <td class="c">{{ $art->unite }}</td>
                        <td class="c">
                            {{ $abrevTva[$art->taux_tva_type] ?? 'TVA' }}
                            ({{ (int) $art->taux_tva_valeur }})
                        </td>
                        <td class="r">{{ $art->remise_article_pct ?? 0 }}</td>
                        <td class="r">{{ number_format($art->total_hors_tva, 0, ',', ' ') }}</td>
                    </tr>
                @endforeach

                <!-- ================= LIGNES TOTAUX ================= -->

                <!-- LIGNE VIDE GAUCHE -->
                <tr>
                    <td colspan="4" style="border:none;"></td>
                    <td colspan="4" style="padding:0; border:none;">

                        <table style="width:100%; border-collapse:collapse; font-size:8.5px;">
                            <tr>
                                <td class="label-total" style="border:1px solid #111;">TOTAL HT</td>
                                <td class="r" style="border:1px solid #111;">
                                    {{ number_format($facture->total_ht, 0, ',', ' ') }}
                                </td>
                            </tr>

                            <tr>
                                <td class="label-total" style="border:1px solid #111;">TVA</td>
                                <td class="r" style="border:1px solid #111;">
                                    {{ number_format($facture->total_tva, 0, ',', ' ') }}
                                </td>
                            </tr>

                            <tr>
                                <td class="label-total bold" style="border:1px solid #111;">
                                    TOTAL TTC
                                </td>
                                <td class="r bold" style="border:1px solid #111;">
                                    {{ number_format($facture->total_ttc, 0, ',', ' ') }}
                                </td>
                            </tr>

                            <tr>
                                <td class="label-total" style="border:1px solid #111;">
                                    AUTRES TAXES
                                </td>
                                <td class="r" style="border:1px solid #111;">
                                    {{ number_format($facture->total_autres_taxes, 0, ',', ' ') }}
                                </td>
                            </tr>

                            <tr>
                                <td class="label-total bold" style="border:1px solid #000; background:transparent;">
                                    TOTAL A PAYER
                                </td>
                                <td class="r bold" style="border:1px solid #000; background:transparent;">
                                    {{ number_format($facture->net_a_payer, 0, ',', ' ') }}
                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

            </tbody>
        </table>

        <!-- ================= TOTAUX ================= -->


        <!-- ================= RESUME ================= -->
        <div class="resume-titre">RESUME DE LA FACTURE</div>

        <table class="table-resume">
            <thead>
                <tr>
                    <th>CATEGORIE</th>
                    <th class="r">SOUS-TOTAL</th>
                    <th class="r">TAUX (%)</th>
                    <th class="r">TOTAL TAXES</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($resumeTva as $ligne)
                    <tr>
                        <td>{{ $ligne['categorie'] }}</td>
                        <td class="r">{{ number_format($ligne['sousTotal'], 0, ',', ' ') }}</td>
                        <td class="r">{{ number_format($ligne['taux'], 2, ',', '') }}%</td>
                        <td class="r">{{ number_format($ligne['totalTaxes'], 0, ',', ' ') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</body>

</html>
