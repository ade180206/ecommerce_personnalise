<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Panier;
use App\Models\Produit;
use App\Models\LignePanier;
use Illuminate\Database\Seeder;

class PanierSeeder extends Seeder
{
    public function run(): void
    {
        $clients = User::where('role', 'customer')->get();

        if ($clients->isEmpty()) {
            $clients = User::factory()->count(5)->create([
                'role' => 'customer',
            ]);
        }

        $produits = Produit::where('est_actif', true)->get();

        if ($produits->isEmpty()) {
            return;
        }

        foreach ($clients as $client) {
            $panier = Panier::firstOrCreate([
                'user_id' => $client->id,
            ]);

            if (!$panier->lignes()->exists()) {
                foreach ($produits->random(min(2, $produits->count())) as $produit) {
                    LignePanier::factory()->create([
                        'panier_id' => $panier->id,
                        'produit_id' => $produit->id,
                    ]);
                }
            }
        }
    }
}