<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditClient extends Model
{
    use HasFactory;

    protected $table = 'credits_clients';

    protected $fillable = [
        'boutique_id',
        'client_id',
        'vente_id',
        'montant_initial',
        'montant_restant',
        'date_echeance',
        'statut',
        'notes'
    ];

    protected $casts = [
        'montant_initial' => 'decimal:2',
        'montant_restant' => 'decimal:2',
        'date_echeance' => 'date',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    public function paiements()
    {
        return $this->hasMany(PaiementCreditClient::class, 'credit_client_id');
    }
}