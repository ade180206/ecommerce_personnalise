<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProduitFactory extends Factory
{
    public function definition(): array
    {
        $nom = fake()->unique()->words(3, true);

        return [
            'categorie_id' => \App\Models\Categorie::factory(),
            'nom' => ucfirst($nom),
            'slug' => Str::slug($nom),
            'description' => fake()->paragraph(),
            'prix' => fake()->randomFloat(2, 1000, 100000),
            'quantite_stock' => fake()->numberBetween(5, 100),
            'chemin_image' => null,
            'champs_personnalisation' => [],
            'est_actif' => true,
        ];
    }
}
