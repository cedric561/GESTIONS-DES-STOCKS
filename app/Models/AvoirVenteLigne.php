<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvoirVenteLigne extends Model
{
    use HasFactory;

    protected $table = 'avoir_vente_lignes';

    protected $fillable = [
        'avoir_vente_id', 'produit_id', 'quantite', 'prix_unitaire_ht',
        'tva_taux', 'total_ht', 'total_tva', 'total_ligne', 'notes'
    ];

    protected $casts = [
        'quantite' => 'decimal:3',
        'prix_unitaire_ht' => 'decimal:2',
        'tva_taux' => 'decimal:2',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ligne' => 'decimal:2',
    ];

    public function avoirVente()
    {
        return $this->belongsTo(AvoirVente::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
