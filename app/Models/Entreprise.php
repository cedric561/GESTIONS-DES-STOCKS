<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model
{
    use HasFactory;

    protected $table = 'entreprises';

    protected $fillable = [
        'nom', 'sigle', 'adresse', 'telephone', 'email', 'site_web',
        'rc_numero', 'nif_numero', 'ncc_numero', 'logo', 'statut'
    ];

    protected $casts = [
        'statut' => 'string',
    ];

    public function boutiques()
    {
        return $this->hasMany(Boutique::class);
    }

    public function utilisateurs()
    {
        return $this->hasMany(User::class);
    }
}