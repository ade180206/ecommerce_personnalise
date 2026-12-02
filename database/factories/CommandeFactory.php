<?php

namespace Database\Factories;

use App\Models\Commande;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Commande> */
class CommandeFactory extends Factory
{
    protected $model = Commande::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'numero_commande' => 'CMD-' . fake()->unique()->numerify('######'),
            'statut' => fake()->randomElement([
                'pending',
                'confirmed',
                'shipped',
                'delivered',
                'cancelled',
            ]),
            'montant_total' => 0,
            'nom_destinataire' => fake()->name(),
            'telephone' => '07' . fake()->numerify('########'),
            'adresse_livraison' => fake()->streetAddress(),
            'ville' => 'Abidjan',
            'commentaire' => fake()->optional()->sentence(),
        ];
    }
}
