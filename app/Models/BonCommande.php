<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonCommande extends Model
{
    use HasFactory;

    protected $table = 'bons_commande';

    protected $fillable = [
        'boutique_id', 'fournisseur_id', 'user_id', 'numero', 'date_commande',
        'date_prevue_livraison', 'statut', 'total_ht', 'total_tva', 'total_ttc', 'notes'
    ];

    protected $casts = [
        'date_commande' => 'date',
        'date_prevue_livraison' => 'date',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lignes()
    {
        return $this->hasMany(BonCommandeLigne::class);
    }

    public function receptions()
    {
        return $this->hasMany(Reception::class);
    }
}
