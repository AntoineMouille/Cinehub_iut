<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Film;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table -> string('type');
            $table->string('url');
            $table->text('description')->nullable();

            // Clé étrangère vers film
            $table->foreignIdFor(Film::class)->constrained('film')->onDelete('cascade'); //ONn supprime le media avec

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }


};
