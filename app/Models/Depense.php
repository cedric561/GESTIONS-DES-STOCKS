<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    use HasFactory;

    protected $table = 'depenses';

    protected $fillable = [
        'boutique_id', 'caisse_session_id', 'user_id', 'numero', 'date_depense',
        'categorie_id', 'categorie', 'libelle', 'montant', 'mode_paiement',
        'reference', 'statut', 'notes'
    ];

    protected $casts = [
        'date_depense' => 'date',
        'montant' => 'decimal:2',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function caisseSession()
    {
        return $this->belongsTo(CaisseSession::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function depenseCategorie()
    {
        return $this->belongsTo(DepenseCategorie::class, 'categorie_id');
    }
}
