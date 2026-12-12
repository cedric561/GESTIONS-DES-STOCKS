<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $table = 'stocks';

    protected $fillable = [
        'boutique_id', 'produit_id', 'quantite', 'quantite_reservee', 'prix_moyen_achat'
    ];

    protected $casts = [
        'quantite' => 'decimal:3',
        'quantite_reservee' => 'decimal:3',
        'prix_moyen_achat' => 'decimal:2',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
