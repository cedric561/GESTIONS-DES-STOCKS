@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Crédit client #{{ $creditClient->id }}</h1>
        <div>
            <a href="{{ route('credits-client.edit', $creditClient) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <a href="{{ route('credits-client.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Montant total</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($creditClient->montant, 2, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Reste à payer</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($creditClient->reste_a_payer, 2, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Statut</div>
                            @php
                                $badgeClass = match($creditClient->statut) {
                                    'solde' => 'success',
                                    'en_retard' => 'danger',
                                    'partiel' => 'warning',
                                    default => 'secondary'
                                };
                            @endphp
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($creditClient->statut) }}</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-info-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Échéance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $creditClient->date_echeance ? $creditClient->date_echeance->format('d/m/Y') : '-' }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Détails</h6>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Client</dt>
                <dd class="col-sm-9">{{ $creditClient->client->nom ?? '-' }}</dd>

                <dt class="col-sm-3">Boutique</dt>
                <dd class="col-sm-9">{{ $creditClient->boutique->nom ?? '-' }}</dd>

                <dt class="col-sm-3">Vente liée</dt>
                <dd class="col-sm-9">{{ $creditClient->vente ? 'Vente #' . $creditClient->vente->id : '-' }}</dd>

                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">{{ $creditClient->description ?? '-' }}</dd>

                <dt class="col-sm-3">Créé le</dt>
                <dd class="col-sm-9">{{ $creditClient->created_at->format('d/m/Y H:i') }}</dd>

                <dt class="col-sm-3">Modifié le</dt>
                <dd class="col-sm-9">{{ $creditClient->updated_at->format('d/m/Y H:i') }}</dd>
            </dl>
        </div>
    </div>

    @if($creditClient->paiements->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Paiements</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Mode paiement</th>
                            <th>Référence</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($creditClient->paiements as $paiement)
                        <tr>
                            <td>{{ $paiement->id }}</td>
                            <td>{{ $paiement->date_paiement->format('d/m/Y H:i') }}</td>
                            <td>{{ number_format($paiement->montant, 2, ',', ' ') }} FCFA</td>
                            <td>{{ $paiement->modePaiement->nom ?? '-' }}</td>
                            <td>{{ $paiement->reference ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection