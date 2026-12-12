<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaiementVente extends Model
{
    use HasFactory;

    protected $table = 'paiements_vente';

    protected $fillable = [
        'vente_id', 'caisse_session_id', 'montant', 'mode', 'reference',
        'date_paiement', 'notes', 'user_id'
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_paiement' => 'date',
    ];

    public function vente()
    {
        return $this->belongsTo(Vente::class);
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
