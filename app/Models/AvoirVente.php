<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvoirVente extends Model
{
    use HasFactory;

    protected $table = 'avoirs_vente';

    protected $fillable = [
        'boutique_id', 'vente_id', 'client_id', 'user_id', 'numero',
        'date_avoir', 'motif', 'total_ht', 'total_tva', 'total_ttc',
        'statut', 'notes'
    ];

    protected $casts = [
        'date_avoir' => 'date',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lignes()
    {
        return $this->hasMany(AvoirVenteLigne::class);
    }
}
