<?php

namespace Database\Factories;

use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LigneCommande> */
class LigneCommandeFactory extends Factory
{
    protected $model = LigneCommande::class;

    public function definition(): array
    {
        return [
            'commande_id' => Commande::factory(),
            'produit_id' => Produit::factory(),
            'nom_produit' => fake()->words(2, true),
            'prix_unitaire' => fake()->randomFloat(2, 5000, 150000),
            'quantite' => fake()->numberBetween(1, 3),
            'donnees_personnalisation' => [
                'couleur' => fake()->randomElement(['Noir', 'Or', 'Argent']),
            ],
        ];
    }
}
