<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaisseSession extends Model
{
    use HasFactory;

    protected $table = 'caisse_sessions';

    protected $fillable = [
        'caisse_id', 'user_id', 'montant_ouverture', 'montant_fermeture',
        'ecart', 'date_ouverture', 'date_fermeture', 'statut', 'observations'
    ];

    protected $casts = [
        'montant_ouverture' => 'decimal:2',
        'montant_fermeture' => 'decimal:2',
        'ecart' => 'decimal:2',
        'date_ouverture' => 'datetime',
        'date_fermeture' => 'datetime',
    ];

    public function caisse()
    {
        return $this->belongsTo(Caisse::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    public function paiementsVente()
    {
        return $this->hasMany(PaiementVente::class);
    }

    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }
}
