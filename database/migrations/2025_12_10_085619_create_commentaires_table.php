<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Film;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('commentaires', function (Blueprint $table) {
            $table->id();

            // Clés étrangères
            //On doit faire un constrained('film') car table film à pas de s donc le programme est pas content
            $table->foreignIdFor(Film::class)->constrained('film')->onDelete('cascade'); //Quand un film supprimé on supprime aussi le commentaire sans ca marche pas
            $table->foreignIdFor(User::class)->constrained()->onDelete('cascade');

            $table->text('content');
            $table->float('note'); // Note entre 0 et 5
            // Statut avec valeur de base pour pas de soucis
            $table->enum('statut', ['validé', 'en_attente', 'supprimé'])->default('en_attente');



            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commentaires');
    }
};
