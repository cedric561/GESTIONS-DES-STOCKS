<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $table = 'ventes';

    protected $fillable = [
        'boutique_id', 'client_id', 'caisse_session_id', 'user_id', 'numero',
        'date_vente', 'statut', 'total_ht', 'total_tva', 'total_ttc', 'remise',
        'montant_paye', 'montant_du', 'mode_paiement', 'notes'
    ];

    protected $casts = [
        'date_vente' => 'date',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
        'remise' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'montant_du' => 'decimal:2',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function caisseSession()
    {
        return $this->belongsTo(CaisseSession::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lignes()
    {
        return $this->hasMany(VenteLigne::class);
    }

    public function paiements()
    {
        return $this->hasMany(PaiementVente::class);
    }

    public function credit()
    {
        return $this->hasOne(CreditClient::class);
    }

    public function avoirs()
    {
        return $this->hasMany(AvoirVente::class);
    }
}
