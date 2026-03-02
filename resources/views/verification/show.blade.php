<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification — {{ $facture->numero_facture }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            padding: 40px 44px;
            max-width: 540px;
            width: 100%;
            text-align: center;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
        }

        .logo {
            width: 120px;
            margin-bottom: 20px;
        }

        .titre {
            font-size: 20px;
            font-weight: 800;
            color: #003366;
            text-align: center;
            margin-bottom: 32px;
            line-height: 1.25;
            text-transform: uppercase;
        }

        /* ── Liste des champs ── */
        .info-list {
            text-align: left;
            margin-bottom: 32px;
        }

        .info-item {
            padding: 16px 0;


        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
        }

        .info-value {
            display: block;
            font-size: 15px;
            color: #333;
            word-break: break-word;
        }

        .info-value.montant {
            font-size: 18px;
            font-weight: 700;
            color: #0d2d6e;
        }

        .info-value.id-verif {
            font-size: 13px;
            color: #555;
            font-family: monospace;
            letter-spacing: 0.5px;
        }

        /* ── Bouton ── */
        .btn-export {
            border-radius: 10px;
            width: 50%;
            background: #0a7fe0;
            color: #fff;
            padding: 16px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.3px;
            transition: background 0.2s;
            text-align: center;
        }

        .btn-export:hover,
        .btn-export:active {
            background: #0960b0;
        }

        /* ══ RESPONSIVE ══ */
        @media (max-width: 560px) {
            body {
                padding: 0;
                align-items: flex-start;
                background: #fff;
            }

            .card {
                border-radius: 0;
                box-shadow: none;
                padding: 32px 20px 40px;
                min-height: 100vh;
            }

            .logo {
                width: 150px;
                margin-bottom: 16px;
            }

            .titre {
                font-size: 24px;
                text-align: center;
                margin-bottom: 28px;
            }

            .info-label {
                font-size: 13px;
            }

            .info-value {
                font-size: 15px;
            }

            .info-value.montant {
                font-size: 17px;
            }
        }
    </style>
</head>

<body style="padding: 10px; background: #f5f5f5; ">
    <div class="card">

        <img src="{{ asset('images/onlylogofne.png') }}" alt="FNE" class="logo">

        <div class="titre">Facture certifiée par la plateforme FNE</div>

        <div class="info-list">

            <div class="info-item">
                <span class="info-label" style="font-size: 19px;">Fournisseur :</span>
                <span class="info-value" style="font-size: 19px;">
                    {{ $facture->user->parametre->raison_sociale ?? '' }}
                    — {{ $facture->user->parametre->ncc ?? '' }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label" style="font-size: 19px;">Client :</span>
                <span class="info-value" style="font-size: 19px;">
                    {{ $facture->client_nom }}
                    @if ($facture->client_ncc)
                        — {{ $facture->client_ncc }}
                    @endif
                </span>
            </div>

            <div class="info-item">
                <span class="info-label" style="font-size: 19px; padding-bottom: 10px;">Numéro de facture :</span>
                <span class="info-value" style="font-size: 19px;">{{ $facture->numero_facture }}</span>
            </div>

            <div class="info-item">
                <span class="info-label" style="font-size: 19px; padding-bottom: 10px;">Date de facturation :</span>
                <span class="info-value" style="font-size: 19px;">{{ $facture->created_at->format('d/m/Y') }}</span>
            </div>

            <div class="info-item">
                <span class="info-label" style="font-size: 19px; padding-bottom: 10px;">ID Vérification :</span>
                <span class="info-value" style="font-size: 19px;">{{ $idVerification }}</span>
            </div>

            <div class="info-item">
                <span class="info-label" style="font-size: 19px; padding-bottom: 10px;">Montant TTC :</span>
                <span class="info-value" style="font-size: 19px;">{{ number_format($facture->total_ttc, 0, ',', ' ') }}
                    CFA</span>
            </div>

        </div>

        <a href="{{ route('verification.pdf', $facture->numero_facture) }}" class="btn-export">
            Exporter
        </a>

    </div>
</body>

</html>
