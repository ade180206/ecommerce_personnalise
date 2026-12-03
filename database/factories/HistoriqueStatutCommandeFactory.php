<?php

namespace Database\Factories;

use App\Models\Commande;
use App\Models\HistoriqueStatutCommande;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<HistoriqueStatutCommande> */
class HistoriqueStatutCommandeFactory extends Factory
{
    protected $model = HistoriqueStatutCommande::class;

    public function definition(): array
    {
        return [
            'commande_id' => Commande::factory(),
            'modifie_par' => User::factory(),
            'ancien_etat' => null,
            'nouveau_etat' => 'pending',
            'commentaire' => 'creation de la commande',
        ];
    }
}
