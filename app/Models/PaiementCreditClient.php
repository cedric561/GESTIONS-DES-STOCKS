<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaiementCreditClient extends Model
{
    protected $fillable = [
        'credit_client_id',
        'montant',
        'date_paiement',
        'mode_paiement',
        'notes',
    ];

    public function creditClient()
    {
        return $this->belongsTo(
            CreditClient::class,
            'credit_client_id'
        );
    }
}