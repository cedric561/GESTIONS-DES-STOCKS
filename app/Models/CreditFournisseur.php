<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditFournisseur extends Model
{
    use HasFactory;

    protected $table = 'credits_fournisseurs';

    protected $fillable = [
        'boutique_id', 'fournisseur_id', 'facture_fournisseur_id',
        'montant_initial', 'montant_restant', 'date_echeance', 'statut', 'notes'
    ];

    protected $casts = [
        'montant_initial' => 'decimal:2',
        'montant_restant' => 'decimal:2',
        'date_echeance' => 'date',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function facture()
    {
        return $this->belongsTo(FactureFournisseur::class, 'facture_fournisseur_id');
    }
}
