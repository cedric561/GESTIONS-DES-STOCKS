@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails du crédit fournisseur</h1>
    </div>

    <div class="card shadow">
        <div class="card-header py-3 bg-gray-50">
            <h6 class="m-0 font-weight-bold text-primary">Crédit fournisseur #{{ $credit->id }}</h6>
        </div>

        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3 font-weight-normal">Fournisseur</dt>
                <dd class="col-sm-9">{{ $credit->fournisseur->nom ?? '-' }}</dd>

                <dt class="col-sm-3 font-weight-normal">Boutique</dt>
                <dd class="col-sm-9">{{ $credit->boutique->nom ?? '-' }}</dd>

                <dt class="col-sm-3 font-weight-normal">Montant total</dt>
                <dd class="col-sm-9">{{ number_format($credit->montant, 2, ',', ' ') }} FCFA</dd>

                <dt class="col-sm-3 font-weight-normal">Reste à payer</dt>
                <dd class="col-sm-9">{{ number_format($credit->reste_a_payer, 2, ',', ' ') }} FCFA</dd>

                <dt class="col-sm-3 font-weight-normal">Échéance</dt>
                <dd class="col-sm-9">{{ $credit->date_echeance ? $credit->date_echeance->format('d/m/Y') : '-' }}</dd>

                <dt class="col-sm-3 font-weight-normal">Date d'enregistrement</dt>
                <dd class="col-sm-9">{{ $credit->created_at ? $credit->created_at->format('d/m/Y H:i') : '-' }}</dd>

                @php
                    $badgeClass = match($credit->statut) {
                        'solde' => 'success',
                        'en_retard' => 'danger',
                        'partiel' => 'warning',
                        default => 'secondary'
                    };
                @endphp
                <dt class="col-sm-3 font-weight-normal">Statut</dt>
                <dd class="col-sm-9">
                    <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($credit->statut) }}</span>
                </dd>

                <dt class="col-sm-3 font-weight-normal">Observations</dt>
                <dd class="col-sm-9">{{ $credit->observations ?? '-' }}</dd>

                <dt class="col-sm-3 font-weight-normal">Bon de commande</dt>
                <dd class="col-sm-9">{{ $credit->bonCommande->reference ?? '-' }}</dd>
            </dl>
        </div>

        <div class="card-footer border-top">
            <a href="{{ route('credits-fournisseur.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
            </a>
        </div>
    </div>
</div>
@endsection