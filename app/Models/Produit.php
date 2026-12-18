<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $table = 'produits';

    protected $fillable = [
        'boutique_id',   'nom','unite', 'description',  'prix_achat', 'prix_vente', 'prix_vente_ttc',
        'tva_taux', 'seuil_alerte', 'stock_max',  'image',
        'actif', 'gerez_stock', 'est_service'
    ];

    protected $casts = [
        'prix_achat' => 'decimal:2',
        'prix_vente' => 'decimal:2',
        'prix_vente_ttc' => 'decimal:2',
        'tva_taux' => 'decimal:2',
        'seuil_alerte' => 'integer',
        'stock_max' => 'integer',
        'actif' => 'boolean',
        'gerez_stock' => 'boolean',
        'est_service' => 'boolean',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

   




    public function stockPourBoutique($boutiqueId)
    {
        return $this->stocks()->where('boutique_id', $boutiqueId)->first();
    }

    public function mouvements()
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function lignesVente()
    {
        return $this->hasMany(VenteLigne::class);
    }

    public function lignesCommande()
    {
        return $this->hasMany(BonCommandeLigne::class);
    }
    // app/Models/Produit.php
        public function stocks()
        {
            return $this->hasMany(Stock::class);
        }

        // Stock disponible dans la boutique du produit (quantité - réservée)
        public function getStockDisponibleAttribute(): float
        {
            $stock = $this->stocks->firstWhere('boutique_id', $this->boutique_id);

            return $stock
                ? max(0, (float) $stock->quantite - (float) $stock->quantite_reservee)
                : 0;
        }


}
