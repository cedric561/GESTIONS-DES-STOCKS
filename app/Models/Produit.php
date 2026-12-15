<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $table = 'produits';

    protected $fillable = [
        'boutique_id', 'categorie_id', 'marque_id', 'code', 'nom',
        'reference', 'description', 'unite', 'prix_achat', 'prix_vente', 'prix_vente_ttc',
        'tva_taux', 'seuil_alerte', 'stock_max', 'code_barre', 'image',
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

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function marque()
    {
        return $this->belongsTo(Marque::class, 'marque_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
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

    public function unite()
    {
        return $this->belongsTo(Unite::class, 'unite', 'symbole');
    }
}
