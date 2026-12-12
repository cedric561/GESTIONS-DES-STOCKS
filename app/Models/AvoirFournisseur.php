<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvoirFournisseur extends Model
{
    use HasFactory;

    protected $table = 'avoirs_fournisseur';

    protected $fillable = [
        'boutique_id', 'facture_fournisseur_id', 'fournisseur_id', 'user_id',
        'numero', 'date_avoir', 'motif', 'total_ht', 'total_tva', 'total_ttc',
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

    public function facture()
    {
        return $this->belongsTo(FactureFournisseur::class, 'facture_fournisseur_id');
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
