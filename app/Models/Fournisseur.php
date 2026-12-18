<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    use HasFactory;

    protected $table = 'fournisseurs';

    protected $fillable = [
        'boutique_id', 'nom',  'adresse', 'ville', 'telephone',  'email',
        
        'encours_max', 'statut'
    ];

    protected $casts = [
        'encours_max' => 'decimal:2',
        'statut' => 'string',
    ];

  

    public function bonsCommande()
    {
        return $this->hasMany(BonCommande::class);
    }

    public function factures()
    {
        return $this->hasMany(FactureFournisseur::class);
    }

    public function credits()
    {
        return $this->hasMany(CreditFournisseur::class);
    }

}
