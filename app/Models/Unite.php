<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unite extends Model
{
    use HasFactory;

    protected $table = 'unites';

    protected $fillable = [
        'boutique_id', 'nom', 'symbole', 'description', 'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function setSymboleAttribute($value)
    {
        $this->attributes['symbole'] = strtoupper($value);
    }

    public function getSymboleAttribute($value)
    {
        return strtoupper($value);
    }

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function produits()
    {
        return $this->hasMany(Produit::class, 'unite', 'symbole');
    }
}
