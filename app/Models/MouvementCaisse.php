<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementCaisse extends Model
{
    public const TYPES = ['depot' => 'Dépôt (entrée)', 'retrait' => 'Retrait (sortie)'];

    protected $table = 'mouvements_caisse';

    protected $fillable = [
        'caisse_session_id', 'user_id', 'type', 'montant', 'libelle', 'reference', 'date_mouvement',
    ];

    protected function casts(): array
    {
        return ['montant' => 'decimal:2', 'date_mouvement' => 'datetime'];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(CaisseSession::class, 'caisse_session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
