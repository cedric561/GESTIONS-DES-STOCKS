<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clients';

    protected $fillable = [
        'boutique_id', 'nom', 'prenom', 'code', 'adresse', 'ville', 'code_postal', 'telephone', 'email',
        'type', 'rc_numero', 'nif_numero', 'encours_max', 'statut',
        'boutique_preferee_id', 'plafond_credit', 'delai_paiement'
    ];

    protected $casts = [
        'encours_max' => 'decimal:2',
        'statut' => 'string',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    public function credits()
    {
        return $this->hasMany(CreditClient::class);
    }

    public function avoirs()
    {
        return $this->hasMany(AvoirVente::class);
    }
}
