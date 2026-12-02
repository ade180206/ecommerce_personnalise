<?php

namespace Database\Factories;

use App\Models\LignePanier;
use App\Models\Panier;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LignePanier> */
class LignePanierFactory extends Factory
{
    protected $model = LignePanier::class;

    public function definition(): array
    {
        return [
            'panier_id' => Panier::factory(),
            'produit_id' => Produit::factory(),
            'quantite' => fake()->numberBetween(1, 3),
            'donnees_personnalisation' => [
                'texte_gravure' => fake()->firstName(),
                'couleur' => fake()->randomElement(['Noir', 'Or', 'Argent']),
            ],
        ];
    }
}