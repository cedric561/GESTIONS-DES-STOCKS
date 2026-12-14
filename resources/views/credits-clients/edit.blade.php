@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Modifier le crédit client #{{ $creditClient->id }}</h1>
        <a href="{{ route('credits-client.show', $creditClient) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informations du crédit</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('credits-client.update', $creditClient) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                        <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required>
                            <option value="">Sélectionner un client</option>
                            @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $creditClient->client_id) == $client->id ? 'selected' : '' }}>{{ $client->nom }}</option>
                            @endforeach
                        </select>
                        @error('client_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="boutique_id" class="form-label">Boutique <span class="text-danger">*</span></label>
                        <select class="form-select @error('boutique_id') is-invalid @enderror" id="boutique_id" name="boutique_id" required>
                            <option value="">Sélectionner une boutique</option>
                            @foreach($boutiques as $boutique)
                            <option value="{{ $boutique->id }}" {{ old('boutique_id', $creditClient->boutique_id) == $boutique->id ? 'selected' : '' }}>{{ $boutique->nom }}</option>
                            @endforeach
                        </select>
                        @error('boutique_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="montant" class="form-label">Montant <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('montant') is-invalid @enderror" id="montant" name="montant" value="{{ old('montant', $creditClient->montant) }}" required>
                        @error('montant')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="date_echeance" class="form-label">Date d'échéance <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date_echeance') is-invalid @enderror" id="date_echeance" name="date_echeance" value="{{ old('date_echeance', $creditClient->date_echeance?->format('Y-m-d')) }}" required>
                        @error('date_echeance')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $creditClient->description) }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('credits-client.show', $creditClient) }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection