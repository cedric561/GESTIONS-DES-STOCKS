<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caisse extends Model
{
    use HasFactory;

    protected $table = 'caisses';

    protected $fillable = [
        'boutique_id', 'nom', 'code', 'type', 'solde_initial', 'devise', 'actif'
    ];

    protected $casts = [
        'solde_initial' => 'decimal:2',
        'actif' => 'boolean',
    ];

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function sessions()
    {
        return $this->hasMany(CaisseSession::class);
    }

    public function sessionCourante()
    {
        return $this->sessions()->where('statut', 'ouverte')->latest('date_ouverture')->first();
    }
}
