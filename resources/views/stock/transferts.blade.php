@extends('layouts.app')

@section('title', 'Transferts de stock')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Transferts de stock</h1>
    <a href="{{ route('stock.transferts.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nouveau transfert
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Boutique</label>
                <select name="boutique_id" class="form-select">
                    <option value="">Toutes</option>
                    @foreach($boutiques as $boutique)
                        <option value="{{ $boutique->id }}" {{ request('boutique_id') == $boutique->id ? 'selected' : '' }}>
                            {{ $boutique->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select">
                    <option value="">Tous</option>
                    <option value="brouillon" {{ request('statut') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                    <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="expedie" {{ request('statut') == 'expedie' ? 'selected' : '' }}>Expédié</option>
                    <option value="recu" {{ request('statut') == 'recu' ? 'selected' : '' }}>Reçu</option>
                    <option value="partiellement_recu" {{ request('statut') == 'partiellement_recu' ? 'selected' : '' }}>Partiellement reçu</option>
                    <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>Annulé</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date début</label>
                <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date fin</label>
                <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-outline-primary w-100">Filtrer</button>
            </div>
        </form>
    </div>
</div>

<!-- Transferts Table -->
<div class="card">
    <div class="card-body p-0">
        @if($transferts->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-box-arrow-in-right display-4"></i>
                <p class="mt-2">Aucun transfert trouvé</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Numéro</th>
                            <th>Date</th>
                            <th>Boutique source</th>
                            <th>Boutique destination</th>
                            <th>Statut</th>
                            <th>Créé par</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transferts as $transfert)
                            <tr>
                                <td>
                                    <strong>{{ $transfert->numero }}</strong>
                                </td>
                                <td>{{ $transfert->date_transfert->format('d/m/Y') }}</td>
                                <td>{{ $transfert->boutiqueSource->nom ?? 'N/A' }}</td>
                                <td>{{ $transfert->boutiqueDestination->nom ?? 'N/A' }}</td>
                                <td>
                                    @php
                                        $statutColors = [
                                            'brouillon' => 'secondary',
                                            'en_attente' => 'warning',
                                            'expedie' => 'info',
                                            'recu' => 'success',
                                            'partiellement_recu' => 'primary',
                                            'annule' => 'danger',
                                        ];
                                        $statutLabels = [
                                            'brouillon' => 'Brouillon',
                                            'en_attente' => 'En attente',
                                            'expedie' => 'Expédié',
                                            'recu' => 'Reçu',
                                            'partiellement_recu' => 'Partiellement reçu',
                                            'annule' => 'Annulé',
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statutColors[$transfert->statut] ?? 'secondary' }}">
                                        {{ $statutLabels[$transfert->statut] ?? ucfirst($transfert->statut) }}
                                    </span>
                                </td>
                                <td>{{ $transfert->user->name ?? 'N/A' }}</td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('stock.transferts.show', $transfert) }}" class="btn btn-outline-primary" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($transfert->statut === 'brouillon')
                                            <a href="{{ route('stock.transferts.edit', $transfert) }}" class="btn btn-outline-secondary" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('stock.transferts.destroy', $transfert) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr ?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @elseif($transfert->statut === 'en_attente')
                                            <a href="{{ route('stock.transferts.expedier', $transfert) }}" class="btn btn-outline-success" title="Expédier">
                                                <i class="bi bi-send"></i>
                                            </a>
                                        @elseif($transfert->statut === 'expedie')
                                            <a href="{{ route('stock.transferts.recevoir', $transfert) }}" class="btn btn-outline-info" title="Recevoir">
                                                <i class="bi bi-box-arrow-in-right"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $transferts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection