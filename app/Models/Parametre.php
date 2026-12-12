<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    use HasFactory;

    protected $table = 'parametres';

    protected $fillable = [
        'boutique_id', 'cle', 'valeur', 'type', 'groupe', 'description'
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }
}
