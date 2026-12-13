<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModePaiement extends Model
{
    use HasFactory;

    protected $table = 'modes_paiement';

    protected $fillable = [
        'boutique_id', 'nom', 'code', 'type', 'actif', 'frais_taux', 'description'
    ];

    protected $casts = [
        'actif' => 'boolean',
        'frais_taux' => 'decimal:2',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class, 'mode_paiement');
    }

    public function paiementsFournisseur()
    {
        return $this->hasMany(PaiementFournisseur::class, 'mode');
    }
}
