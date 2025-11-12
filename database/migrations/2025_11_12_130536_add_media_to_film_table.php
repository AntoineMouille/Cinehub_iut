<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(){
        Schema::table('film', function (Blueprint $table) { // Modifier la table 'films'
            $table->string('media')->nullable()->after('synopsis'); // Ajouter une colonne 'media' de type string, pouvant être nulle, après la colonne 'description'
        });
    }
};
