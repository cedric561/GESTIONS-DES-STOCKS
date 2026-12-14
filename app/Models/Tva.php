<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tva extends Model
{
    use HasFactory;

    protected $table = 'tvas';

    protected $fillable = [
        'boutique_id',
        'code',
        'libelle',
        'taux',
        'type',
        'actif',
        'est_defaut_vente',
        'est_defaut_achat',
    ];

    protected $casts = [
        'taux' => 'decimal:2',
        'actif' => 'boolean',
        'est_defaut_vente' => 'boolean',
        'est_defaut_achat' => 'boolean',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeDefautVente($query)
    {
        return $query->where('est_defaut_vente', true);
    }

    public function scopeDefautAchat($query)
    {
        return $query->where('est_defaut_achat', true);
    }
}