@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Échéances à venir (7 jours)</h1>
        <a href="{{ route('credits-fournisseur.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Crédits arrivant à échéance</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fournisseur</th>
                            <th>Boutique</th>
                            <th>Montant</th>
                            <th>Reste à payer</th>
                            <th>Échéance</th>
                            <th>Jours restants</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($credits as $credit)
                        <tr>
                            <td>{{ $credit->id }}</td>
                            <td>{{ $credit->fournisseur->nom ?? '-' }}</td>
                            <td>{{ $credit->boutique->nom ?? '-' }}</td>
                            <td>{{ number_format($credit->montant, 2, ',', ' ') }} FCFA</td>
                            <td>{{ number_format($credit->reste_a_payer, 2, ',', ' ') }} FCFA</td>
                            <td>{{ $credit->date_echeance ? $credit->date_echeance->format('d/m/Y') : '-' }}</td>
                            <td>{{ $credit->date_echeance ? $credit->date_echeance->diffInDays(now(), false) : '-' }}</td>
                            <td>
                                @php
                                    $badgeClass = match($credit->statut) {
                                        'solde' => 'success',
                                        'en_retard' => 'danger',
                                        'partiel' => 'warning',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($credit->statut) }}</span>
                            </td>
                            <td>
                                <a href="{{ route('credits-fournisseur.show', $credit) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('credits-fournisseur.payer', $credit) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-money-bill-wave"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Aucune échéance à venir.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $credits->links() }}
        </div>
    </div>
</div>
@endsection