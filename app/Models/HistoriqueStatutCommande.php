<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueStatutCommande extends Model
{
    use HasFactory;
    protected $table = 'historiques_etat_commande';

    public const UPDATED_AT = null;

    protected $fillable = [
        'commande_id',
        'modifie_par',
        'ancien_etat',
        'nouveau_etat',
        'commentaire',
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