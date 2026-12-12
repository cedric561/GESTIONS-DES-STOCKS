<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaiementFournisseur extends Model
{
    use HasFactory;

    protected $table = 'paiements_fournisseur';

    protected $fillable = [
        'facture_fournisseur_id', 'caisse_session_id', 'montant', 'mode',
        'reference', 'date_paiement', 'notes', 'user_id'
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_paiement' => 'date',
    ];

    public function facture()
    {
        return $this->belongsTo(FactureFournisseur::class, 'facture_fournisseur_id');
    }

    public function caisseSession()
    {
        return $this->belongsTo(CaisseSession::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
