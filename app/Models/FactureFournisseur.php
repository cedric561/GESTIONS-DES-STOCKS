<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactureFournisseur extends Model
{
    use HasFactory;

    protected $table = 'factures_fournisseur';

    protected $fillable = [
        'boutique_id', 'fournisseur_id', 'reception_id', 'user_id', 'numero',
        'numero_fournisseur', 'date_facture', 'date_echeance', 'statut',
        'total_ht', 'total_tva', 'total_ttc', 'montant_paye', 'montant_du', 'notes'
    ];

    protected $casts = [
        'date_facture' => 'date',
        'date_echeance' => 'date',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'montant_du' => 'decimal:2',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function reception()
    {
        return $this->belongsTo(Reception::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function paiements()
    {
        return $this->hasMany(PaiementFournisseur::class);
    }

    public function credit()
    {
        return $this->hasOne(CreditFournisseur::class);
    }

    public function avoirs()
    {
        return $this->hasMany(AvoirFournisseur::class);
    }
}
