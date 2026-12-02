<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueStatutCommande extends Model
{
    protected $table = 'historiques_status_commandes';

    public const UPDATED_AT = null;

    protected $fillable = [
        'commande_id',
        'modifie_par',
        'acien_statut',
        'nouveau_statut',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'modifie_par');
    }
}