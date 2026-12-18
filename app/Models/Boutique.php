<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Fournisseur;

class Boutique extends Model
{
    use HasFactory;

    protected $table = 'boutiques';

    protected $fillable = [
       
        'nom',
        'adresse',
        'ville',
        'telephone',
        'email',
        'gerant_nom',
        'statut',
        'est_principale',
        'config_tva',
        'config_devise',
    ];

    protected $casts = [
        'config_tva' => 'array',
        'config_devise' => 'array',
        'statut' => 'string',
        'est_principale' => 'boolean',
    ];

    

    public function utilisateurs()
    {
        return $this->hasMany(User::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    public function caisses()
    {
        return $this->hasMany(Caisse::class);
    }

    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

   

    public function creditsClients()
    {
        return $this->hasMany(CreditClient::class);
    }

    public function creditsFournisseurs()
    {
        return $this->hasMany(CreditFournisseur::class);
    }

    public function bonsCommande()
    {
        return $this->hasMany(BonCommande::class);
    }
    public function fournisseurs()
{
    return $this->belongsToMany(Fournisseur::class)
        ->withTimestamps();
}
}