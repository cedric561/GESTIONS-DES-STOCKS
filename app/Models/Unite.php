<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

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

    protected function symbole(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => strtoupper($value),
            set: fn ($value) => strtoupper($value),
        );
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
