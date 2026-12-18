<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport de stock</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #334155;
        }

        .header {
            border-bottom: 3px solid #243f73;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #243f73;
            font-size: 22px;
            margin: 0 0 6px;
        }

        .subtitle {
            color: #64748b;
            font-size: 10px;
        }

        .date {
            text-align: right;
            color: #64748b;
            font-size: 9px;
        }

        .stats {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 8px 0;
        }

        .stats td {
            width: 25%;
            padding: 12px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
        }

        .stat-label {
            color: #64748b;
            font-size: 9px;
            margin-bottom: 6px;
        }

        .stat-value {
            color: #243f73;
            font-size: 16px;
            font-weight: bold;
        }

        .section-title {
            color: #243f73;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        table.products {
            width: 100%;
            border-collapse: collapse;
        }

        .products th {
            background: #243f73;
            color: white;
            padding: 9px 6px;
            text-align: left;
            font-size: 9px;
        }

        .products td {
            padding: 8px 6px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 9px;
        }

        .products tr:nth-child(even) {
            background: #f8fafc;
        }

        .text-right {
            text-align: right;
        }

        .status {
            font-weight: bold;
        }

        .normal {
            color: #15803d;
        }

        .alerte {
            color: #d97706;
        }

        .rupture {
            color: #dc2626;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #cbd5e1;
            text-align: center;
            color: #64748b;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="date">
            Généré le {{ now()->format('d/m/Y à H:i') }}
        </div>

        <h1>RAPPORT DE STOCK</h1>

        <div class="subtitle">
            État détaillé des produits et valorisation du stock
        </div>
    </div>

    <table class="stats">
        <tr>
            <td>
                <div class="stat-label">Produits référencés</div>
                <div class="stat-value">{{ $nbProduitsStock }}</div>
            </td>

            <td>
                <div class="stat-label">Valorisation du stock HT</div>
                <div class="stat-value">
                    {{ number_format($valorisationHt, 0, ',', ' ') }} FCFA
                </div>
            </td>

            <td>
                <div class="stat-label">Produits en alerte</div>
                <div class="stat-value">{{ $nbAlerte }}</div>
            </td>

            <td>
                <div class="stat-label">Produits en rupture</div>
                <div class="stat-value">{{ $nbRupture }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Détail des stocks</div>

    <table class="products">
        <thead>
            <tr>
                <th>N°</th>
                <th>Produit</th>
                <th>Boutique</th>
                <th class="text-right">Quantité</th>
                <th class="text-right">Seuil d'alerte</th>
                <th class="text-right">Prix d'achat</th>
                <th class="text-right">Valorisation HT</th>
                <th>Statut</th>
            </tr>
        </thead>

        <tbody>
            @forelse($stocks as $stock)
                @php
                    $quantite = $stock->quantite;
                    $seuil = $stock->produit->seuil_alerte ?? 0;
                    $prixAchat = $stock->produit->prix_achat ?? 0;
                    $valorisation = $quantite * $prixAchat;

                    if ($quantite <= 0) {
                        $statut = 'Rupture';
                        $classe = 'rupture';
                    } elseif ($quantite <= $seuil) {
                        $statut = 'Alerte';
                        $classe = 'alerte';
                    } else {
                        $statut = 'Normal';
                        $classe = 'normal';
                    }
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $stock->produit->nom ?? 'Produit supprimé' }}</td>

                    <td>{{ $stock->boutique->nom ?? '—' }}</td>

                    <td class="text-right">
                        {{ number_format($quantite, 2, ',', ' ') }}
                    </td>

                    <td class="text-right">
                        {{ number_format($seuil, 2, ',', ' ') }}
                    </td>

                    <td class="text-right">
                        {{ number_format($prixAchat, 0, ',', ' ') }} FCFA
                    </td>

                    <td class="text-right">
                        {{ number_format($valorisation, 0, ',', ' ') }} FCFA
                    </td>

                    <td class="status {{ $classe }}">
                        {{ $statut }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:20px;">
                        Aucun produit trouvé pour ce rapport.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Document généré automatiquement par l'application de gestion de stock.
    </div>

</body>
</html>