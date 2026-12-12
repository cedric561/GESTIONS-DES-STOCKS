<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transfert extends Model
{
    use HasFactory;

    protected $table = 'transferts';

    protected $fillable = [
        'boutique_source_id', 'boutique_destination_id', 'user_id', 'numero',
        'date_transfert', 'statut', 'notes'
    ];

    protected $casts = [
        'date_transfert' => 'date',
    ];

    public function boutiqueSource()
    {
        return $this->belongsTo(Boutique::class, 'boutique_source_id');
    }

    public function boutiqueDestination()
    {
        return $this->belongsTo(Boutique::class, 'boutique_destination_id');
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lignes()
    {
        return $this->hasMany(TransfertLigne::class);
    }
}
