<?php

// =========================================================================
// 3. TABLE : produits
// Commande : php artisan make:migration creer_table_produits
// =========================================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categorie_id')->constrained('categories')->restrictOnDelete();
            $table->string('nom', 180);
            $table->string('slug', 200)->unique();
            $table->text('description')->nullable();
            $table->decimal('prix', 12, 2);
            $table->unsignedInteger('quantite_stock')->default(0);
            $table->string('chemin_image')->nullable();
            $table->json('champs_personnalisation')->nullable();
            $table->boolean('est_actif')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};