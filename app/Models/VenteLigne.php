<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenteLigne extends Model
{
    use HasFactory;

    protected $table = 'vente_lignes';

    protected $fillable = [
        'vente_id', 'produit_id', 'quantite', 'prix_unitaire_ht', 'tva_taux',
        'remise', 'total_ht', 'total_tva', 'total_ligne', 'notes'
    ];

    protected $casts = [
        'quantite' => 'decimal:3',
        'prix_unitaire_ht' => 'decimal:2',
        'tva_taux' => 'decimal:2',
        'remise' => 'decimal:2',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ligne' => 'decimal:2',
    ];

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
