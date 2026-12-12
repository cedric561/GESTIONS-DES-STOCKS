<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransfertLigne extends Model
{
    use HasFactory;

    protected $table = 'transfert_lignes';

    protected $fillable = [
        'transfert_id', 'produit_id', 'quantite', 'quantite_recue', 'notes'
    ];

    protected $casts = [
        'quantite' => 'decimal:3',
        'quantite_recue' => 'decimal:3',
    ];

    public function transfert()
    {
        return $this->belongsTo(Transfert::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
