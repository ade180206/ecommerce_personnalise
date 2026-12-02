
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Conserver les éventuelles données des colonnes françaises
        // sans écraser les données déjà présentes dans les colonnes anglaises.
        DB::statement("
            UPDATE users
            SET phone = COALESCE(phone, telephone),
                address = COALESCE(address, adresse)
        ");

        // 2. Supprimer les colonnes ajoutées en français.
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['telephone', 'adresse']);
        });

        // 3. Renommer la clé étrangère du panier.
        Schema::table('paniers', function (Blueprint $table) {
            $table->renameColumn('utilisateur_id', 'user_id');
        });

        // 4. Renommer la clé étrangère des commandes.
        Schema::table('commandes', function (Blueprint $table) {
            $table->renameColumn('utilisateur_id', 'user_id');
        });
    }

    public function down(): void
    {
        // Annuler les renommages.
        Schema::table('commandes', function (Blueprint $table) {
            $table->renameColumn('user_id', 'utilisateur_id');
        });

        Schema::table('paniers', function (Blueprint $table) {
            $table->renameColumn('user_id', 'utilisateur_id');
        });

        // Restaurer les anciennes colonnes françaises.
        Schema::table('users', function (Blueprint $table) {
            $table->string('telephone', 20)->nullable();
            $table->string('adresse', 255)->nullable();
        });

        // Restaurer leurs valeurs.
        DB::statement("
            UPDATE users
            SET telephone = phone,
                adresse = address
        ");
    }
};
