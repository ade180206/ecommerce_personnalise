<?php

// =========================================================================
// 7. TABLE : lignes_commande
// Commande : php artisan make:migration creer_table_lignes_commande
// =========================================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lignes_commande', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->constrained('commandes')->cascadeOnDelete();
            $table->foreignId('produit_id')->nullable()->constrained('produits')->nullOnDelete();
            $table->string('nom_produit', 180);
            $table->decimal('prix_unitaire', 12, 2);
            $table->unsignedInteger('quantite');
            $table->json('donnees_personnalisation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lignes_commande');
    }
};