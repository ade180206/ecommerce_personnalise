<?php

// =========================================================================
// 6. TABLE : commandes
// Commande : php artisan make:migration creer_table_commandes
// =========================================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_commande', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->decimal('montant_total', 12, 2);
            $table->text('adresse_livraison');
            $table->string('statut', 20)->default('en_attente')->index(); // en_attente, confirmee, expediee, livree, annulee
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};