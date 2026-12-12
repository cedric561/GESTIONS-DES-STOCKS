<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reception extends Model
{
    use HasFactory;

    protected $table = 'receptions';

    protected $fillable = [
        'boutique_id', 'bon_commande_id', 'fournisseur_id', 'user_id',
        'numero', 'date_reception', 'statut', 'total_ht', 'total_tva',
        'total_ttc', 'notes'
    ];

    protected $casts = [
        'date_reception' => 'date',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function bonCommande()
    {
        return $this->belongsTo(BonCommande::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lignes()
    {
        return $this->hasMany(ReceptionLigne::class);
    }

    public function facture()
    {
        return $this->hasOne(FactureFournisseur::class);
    }
}
