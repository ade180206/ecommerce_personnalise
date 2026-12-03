<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Commande extends Model
{
    use HasFactory;
    protected $table = 'commandes';

    protected $fillable = [
        'user_id',
        'numero_commande',
        'statut',
        'montant_total',
        'nom_destinataire',
        'telephone',
        'adresse_livraison',
        'ville',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'montant_total' => 'decimal:2',
        ];
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneCommande::class, 'commande_id');
    }

    public function historiquesStatuts(): HasMany
    {
        return $this->hasMany(HistoriqueStatutCommande::class, 'commande_id');
    }
}