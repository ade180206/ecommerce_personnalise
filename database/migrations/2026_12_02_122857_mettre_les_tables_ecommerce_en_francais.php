
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Renommer les tables
        Schema::rename('products', 'produits');
        Schema::rename('carts', 'paniers');
        Schema::rename('cart_items', 'lignes_panier');
        Schema::rename('orders', 'commandes');
        Schema::rename('order_items', 'lignes_commande');
        Schema::rename('order_status_histories', 'historiques_etat_commande');

        // 2. Table produits
        Schema::table('produits', function (Blueprint $table) {
            $table->renameColumn('category_id', 'categorie_id');
            $table->renameColumn('name', 'nom');
            $table->renameColumn('price', 'prix');
            $table->renameColumn('stock_quantity', 'quantite_stock');
            $table->renameColumn('image_path', 'chemin_image');
            $table->renameColumn('customization_options', 'champs_personnalisation');
            $table->renameColumn('is_active', 'est_actif');
        });

        // 3. Table paniers
        Schema::table('paniers', function (Blueprint $table) {
            $table->renameColumn('user_id', 'utilisateur_id');
        });

        // 4. Table lignes_panier
        Schema::table('lignes_panier', function (Blueprint $table) {
            $table->renameColumn('cart_id', 'panier_id');
            $table->renameColumn('product_id', 'produit_id');
            $table->renameColumn('quantity', 'quantite');
            $table->renameColumn('customization_data', 'donnees_personnalisation');
        });

        // 5. Table commandes
        Schema::table('commandes', function (Blueprint $table) {
            $table->renameColumn('user_id', 'utilisateur_id');
            $table->renameColumn('order_number', 'numero_commande');
            $table->renameColumn('status', 'statut');
            $table->renameColumn('total_amount', 'montant_total');
            $table->renameColumn('recipient_name', 'nom_destinataire');
            $table->renameColumn('phone', 'telephone');
            $table->renameColumn('shipping_address', 'adresse_livraison');
            $table->renameColumn('city', 'ville');
            $table->renameColumn('notes', 'commentaire');
        });

        // 6. Table lignes_commande
        Schema::table('lignes_commande', function (Blueprint $table) {
            $table->renameColumn('order_id', 'commande_id');
            $table->renameColumn('product_id', 'produit_id');
            $table->renameColumn('product_name', 'nom_produit');
            $table->renameColumn('unit_price', 'prix_unitaire');
            $table->renameColumn('quantity', 'quantite');
            $table->renameColumn('customization_data', 'donnees_personnalisation');
        });

        // 7. Table historiques_etat_commande
        Schema::table('historiques_etat_commande', function (Blueprint $table) {
            $table->renameColumn('order_id', 'commande_id');
            $table->renameColumn('changed_by', 'modifie_par');
            $table->renameColumn('old_status', 'ancien_etat');
            $table->renameColumn('new_status', 'nouvel_etat');
            $table->renameColumn('comment', 'commentaire');
        });
    }

    public function down(): void
    {
        // Annuler les renommages des colonnes

        Schema::table('historiques_etat_commande', function (Blueprint $table) {
            $table->renameColumn('commande_id', 'order_id');
            $table->renameColumn('modifie_par', 'changed_by');
            $table->renameColumn('ancien_etat', 'old_status');
            $table->renameColumn('nouvel_etat', 'new_status');
            $table->renameColumn('commentaire', 'comment');
        });

        Schema::table('lignes_commande', function (Blueprint $table) {
            $table->renameColumn('commande_id', 'order_id');
            $table->renameColumn('produit_id', 'product_id');
            $table->renameColumn('nom_produit', 'product_name');
            $table->renameColumn('prix_unitaire', 'unit_price');
            $table->renameColumn('quantite', 'quantity');
            $table->renameColumn('donnees_personnalisation', 'customization_data');
        });

        Schema::table('commandes', function (Blueprint $table) {
            $table->renameColumn('utilisateur_id', 'user_id');
            $table->renameColumn('numero_commande', 'order_number');
            $table->renameColumn('statut', 'status');
            $table->renameColumn('montant_total', 'total_amount');
            $table->renameColumn('nom_destinataire', 'recipient_name');
            $table->renameColumn('telephone', 'phone');
            $table->renameColumn('adresse_livraison', 'shipping_address');
            $table->renameColumn('ville', 'city');
            $table->renameColumn('commentaire', 'notes');
        });

        Schema::table('lignes_panier', function (Blueprint $table) {
            $table->renameColumn('panier_id', 'cart_id');
            $table->renameColumn('produit_id', 'product_id');
            $table->renameColumn('quantite', 'quantity');
            $table->renameColumn('donnees_personnalisation', 'customization_data');
        });

        Schema::table('paniers', function (Blueprint $table) {
            $table->renameColumn('utilisateur_id', 'user_id');
        });

        Schema::table('produits', function (Blueprint $table) {
            $table->renameColumn('categorie_id', 'category_id');
            $table->renameColumn('nom', 'name');
            $table->renameColumn('prix', 'price');
            $table->renameColumn('quantite_stock', 'stock_quantity');
            $table->renameColumn('chemin_image', 'image_path');
            $table->renameColumn('champs_personnalisation', 'customization_options');
            $table->renameColumn('est_actif', 'is_active');
        });

        // Restaurer les noms anglais des tables
        Schema::rename('historiques_etat_commande', 'order_status_histories');
        Schema::rename('lignes_commande', 'order_items');
        Schema::rename('commandes', 'orders');
        Schema::rename('lignes_panier', 'cart_items');
        Schema::rename('paniers', 'carts');
        Schema::rename('produits', 'products');
    }
};
