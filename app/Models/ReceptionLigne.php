<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceptionLigne extends Model
{
    use HasFactory;

    protected $table = 'reception_lignes';

    protected $fillable = [
        'reception_id', 'produit_id', 'bon_commande_ligne_id', 'quantite',
        'prix_unitaire_ht', 'tva_taux', 'total_ht', 'total_tva', 'total_ligne', 'notes'
    ];

    protected $casts = [
        'quantite' => 'decimal:3',
        'prix_unitaire_ht' => 'decimal:2',
        'tva_taux' => 'decimal:2',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ligne' => 'decimal:2',
    ];

    public function reception()
    {
        return $this->belongsTo(Reception::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function bonCommandeLigne()
    {
        return $this->belongsTo(BonCommandeLigne::class);
    }
}
