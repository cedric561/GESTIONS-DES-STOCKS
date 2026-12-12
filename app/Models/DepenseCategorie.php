<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepenseCategorie extends Model
{
    use HasFactory;

    protected $table = 'depense_categories';

    protected $fillable = [
        'boutique_id', 'nom', 'code', 'description', 'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function depenses()
    {
        return $this->hasMany(Depense::class, 'categorie_id');
    }
}
