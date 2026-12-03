<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produit;
use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\HistoriqueStatutCommande;
use Illuminate\Database\Seeder;

class CommandeSeeder extends Seeder
{
    public function run(): void
    {
        if (Commande::exists()) {
            return;
        }

        $clients = User::where('role', 'customer')->get();
        $produits = Produit::where('est_actif', true)->get();

        if ($clients->isEmpty() || $produits->isEmpty()) {
            return;
        }

        foreach ($clients->take(5) as $client) {
            $commande = Commande::factory()->create([
                'user_id' => $client->id,
                'statut' => 'pending',
                'montant_total' => 0,
            ]);

            $total = 0;

            foreach ($produits->random(min(2, $produits->count())) as $produit) {
                $quantite = 1;

                LigneCommande::factory()->create([
                    'commande_id' => $commande->id,
                    'produit_id' => $produit->id,
                    'nom_produit' => $produit->nom,
                    'prix_unitaire' => $produit->prix,
                    'quantite' => $quantite,
                ]);

                $total += $produit->prix * $quantite;
            }

            $commande->update([
                'montant_total' => $total,
            ]);

            HistoriqueStatutCommande::factory()->create([
                'commande_id' => $commande->id,
                'modifie_par' => $client->id,
                'ancien_etat' => null,
                'nouvel_etat' => 'pending',
                'commentaire' => 'creation de la commande',
            ]);
        }
    }
}