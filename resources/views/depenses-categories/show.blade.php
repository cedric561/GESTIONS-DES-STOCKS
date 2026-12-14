@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ $depenseCategorie->nom }}</h1>
        <div>
            <a href="{{ route('depenses.categories.edit', $depenseCategorie) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <a href="{{ route('depenses.categories.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Détails de la catégorie</h6>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9">{{ $depenseCategorie->id }}</dd>

                <dt class="col-sm-3">Nom</dt>
                <dd class="col-sm-9">{{ $depenseCategorie->nom }}</dd>

                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">{{ $depenseCategorie->description ?? '-' }}</dd>

                <dt class="col-sm-3">Statut</dt>
                <dd class="col-sm-9">
                    <span class="badge bg-{{ $depenseCategorie->actif ? 'success' : 'secondary' }}">
                        {{ $depenseCategorie->actif ? 'Active' : 'Inactive' }}
                    </span>
                </dd>

                <dt class="col-sm-3">Nombre de dépenses</dt>
                <dd class="col-sm-9">{{ $depenseCategorie->depenses_count }}</dd>

                <dt class="col-sm-3">Créé le</dt>
                <dd class="col-sm-9">{{ $depenseCategorie->created_at->format('d/m/Y H:i') }}</dd>

                <dt class="col-sm-3">Modifié le</dt>
                <dd class="col-sm-9">{{ $depenseCategorie->updated_at->format('d/m/Y H:i') }}</dd>
            </dl>
        </div>
    </div>

    @if($depenseCategorie->depenses_count > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Dépenses associées</h6>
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
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($depenseCategorie->depenses as $depense)
                        <tr>
                            <td>{{ $depense->id }}</td>
                            <td>{{ $depense->date_depense->format('d/m/Y') }}</td>
                            <td>{{ number_format($depense->montant, 2, ',', ' ') }} FCFA</td>
                            <td>{{ $depense->modePaiement->nom ?? '-' }}</td>
                            <td>{{ $depense->description ?? '-' }}</td>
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