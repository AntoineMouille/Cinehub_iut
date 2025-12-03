<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNomPrenomToUsersTable extends Migration
{
    public function up(): void
    {
        // Vérifie et ajoute les colonnes si elles n'existent pas
        if (! Schema::hasColumn('users', 'nom') || ! Schema::hasColumn('users', 'prenom')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'nom')) {
                    $table->string('nom')->nullable()->after('id');
                }
                if (! Schema::hasColumn('users', 'prenom')) {
                    $table->string('prenom')->nullable()->after('nom');
                }
            });
        }
    }

    public function down(): void
    {
        // Attention : sqlite peut ne pas supporter dropColumn ; en cas d'échec, utiliser migrate:fresh
        if (Schema::hasColumn('users', 'nom') || Schema::hasColumn('users', 'prenom')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'prenom')) {
                    $table->dropColumn('prenom');
                }
                if (Schema::hasColumn('users', 'nom')) {
                    $table->dropColumn('nom');
                }
            });
        }
    }
}

