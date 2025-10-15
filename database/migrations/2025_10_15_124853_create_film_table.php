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
        Schema::create('film', function (Blueprint $table) {
            $table->id(); // id unique
            $table->string('titre'); // titre du film
            $table->date('date_sortie'); // date de sortie
            $table->text('synopsis'); // résumé du scénario
            $table->integer('duree'); // durée en minutes
            $table->float('note', 2,1)->default(0); // note moyenne entre 0 et 5/ Au max 2 chiffres et 1 chiffre apres la virgule
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('film');
    }
};
