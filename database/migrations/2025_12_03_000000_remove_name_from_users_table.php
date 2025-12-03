<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveNameFromUsersTable extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'name')) {
            return;
        }

        try {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('name');
            });
        } catch (\Throwable $e) {
            // SQLite may ne pas supporter dropColumn — informer l'utilisateur
            throw new \RuntimeException('Impossible de supprimer la colonne `name` automatiquement (SQLite limite). Sauvegardez la base et exécutez `php artisan migrate:fresh --seed` ou recréez la table manuellement.');
        }
    }

    public function down(): void
    {
        // Ajouter de nouveau la colonne comme nullable pour éviter d'échouer si des enregistrements existent
        if (! Schema::hasColumn('users', 'name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('name')->nullable()->after('id');
            });
        }
    }
}
