@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails de la dépense</h1>
    </div>

    <div class="card shadow">
        <div class="card-header py-3 bg-gray-50">
            <h6 class="m-0 font-weight-bold text-primary">Dépense #{{ $depense->id }}</h6>
        </div>

        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3 font-weight-normal">Date</dt>
                <dd class="col-sm-9">{{ $depense->date_depense ? $depense->date_depense->format('d/m/Y') : '-' }}</dd>

                <dt class="col-sm-3 font-weight-normal">Catégorie</dt>
                <dd class="col-sm-9">{{ $depense->categorie->nom ?? '-' }}</dd>

                <dt class="col-sm-3 font-weight-normal">Boutique</dt>
                <dd class="col-sm-9">{{ $depense->boutique->nom ?? '-' }}</dd>

                <dt class="col-sm-3 font-weight-normal">Libellé</dt>
                <dd class="col-sm-9">{{ $depense->libelle }}</dd>

                <dt class="col-sm-3 font-weight-normal">Mode paiement</dt>
                <dd class="col-sm-9">{{ $depense->mode_paiement ?? '-' }}</dd>

                <dt class="col-sm-3 font-weight-normal">Montant</dt>
                <dd class="col-sm-9">{{ number_format($depense->montant, 2, ',', ' ') }} FCFA</dd>

                <dt class="col-sm-3 font-weight-normal">Statut</dt>
                <dd class="col-sm-9">
                    <span class="badge bg-{{ match($depense->statut) {
                        'validee' => 'success',
                        'en_attente' => 'warning',
                        'rejetee' => 'danger',
                        default => 'secondary'
                    }}">{{ ucfirst($depense->statut) }}</span>
                </dd>

                <dt class="col-sm-3 font-weight-normal">Observations</dt>
                <dd class="col-sm-9">{{ $depense->observations ?? '-' }}</dd>

                <dt class="col-sm-3 font-weight-normal">Created at</dt>
                <dd class="col-sm-9">{{ $depense->created_at ? $depense->created_at->format('d/m/Y H:i') : '-' }}</dd>
            </dl>
        </div>

        <div class="card-footer border-top">
            <a href="{{ route('depenses.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
            </a>
        </div>
    </div>
</div>
@endsection