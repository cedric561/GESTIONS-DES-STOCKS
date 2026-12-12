<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonCommandeLigne extends Model
{
    use HasFactory;

    protected $table = 'bon_commande_lignes';

    protected $fillable = [
        'bon_commande_id', 'produit_id', 'quantite', 'prix_unitaire_ht',
        'tva_taux', 'total_ht', 'total_tva', 'total_ligne', 'quantite_recue', 'notes'
    ];

    protected $casts = [
        'quantite' => 'decimal:3',
        'prix_unitaire_ht' => 'decimal:2',
        'tva_taux' => 'decimal:2',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ligne' => 'decimal:2',
        'quantite_recue' => 'decimal:3',
    ];

    public function bonCommande()
    {
        return $this->belongsTo(BonCommande::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
