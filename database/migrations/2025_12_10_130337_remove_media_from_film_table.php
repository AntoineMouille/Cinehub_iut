<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('film', function (Blueprint $table) {
            $table->dropColumn('media'); // supprime l'anciennne colonne
        });
    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::table('film', function (Blueprint $table) {
            $table->string('media')->nullable(); // rajoute la colonne pour un retour en arriere
        });
    }
};
