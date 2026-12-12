<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventaireLigne extends Model
{
    use HasFactory;

    protected $table = 'inventaire_lignes';

    protected $fillable = [
        'inventaire_id', 'produit_id', 'quantite_systeme', 'quantite_physique',
        'ecart', 'valeur_ecart', 'notes'
    ];

    protected $casts = [
        'quantite_systeme' => 'decimal:3',
        'quantite_physique' => 'decimal:3',
        'ecart' => 'decimal:3',
        'valeur_ecart' => 'decimal:2',
    ];

    public function inventaire()
    {
        return $this->belongsTo(Inventaire::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
