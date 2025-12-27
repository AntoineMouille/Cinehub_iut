<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Film;
use App\Models\Commentaire;
use App\Models\Media;

class DatabaseSeeder extends Seeder {
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run() : void {

        //On va créer des gens ici
        //Admin
        $admin = User::factory()->create([
            'nom' => 'Admin',
            'prenom' => 'User',
            'email' => 'admin@cinehub.com',
            'role' => 'admin',
            'password' => bcrypt('password'), // Mot de passe : password
        ]);

        // Gestionnaire
        $gestionnaire = User::factory()->create([
            'nom' => 'Gestionnaire',
            'prenom' => 'User',
            'email' => 'gestion@cinehub.com',
            'role' => 'gestionnaire',
            'password' => bcrypt('password'),
        ]);

        // Authentifié
        $user = User::factory()->create([ //Ici appel de la factory User
            'nom' => 'Authentifié',
            'prenom' => 'User',
            'email' => 'user@cinehub.com',
            'role' => 'user',
            'password' => bcrypt('password'),
        ]);

        //Les données
        $this->call([
            GenreSeeder::class,
            ActeurSeeder::class,
            FilmSeeder::class,
        ]);

        //Les relations
        $this->call([
            FilmGenreSeeder::class,
            ParticipeSeeder::class,
            MediaSeeder::class,
        ]);

        //Prendre les filsm
        $films = Film::all();

        //CRéation des commentaires.
        foreach ($films as $film) {
            Commentaire::factory(3)->create([
                'film_id' => $film->id, // On lie le commentaire au film actuel
                'user_id' => $user->id,  // On lie le commentaire à l'utilisateur lambda
            ]);
        }

        foreach ($films as $film) {
            Commentaire::factory(3)->create([
                'film_id' => $film->id, // On lie le commentaire au film actuel
                'user_id' => $gestionnaire->id,  // On lie le commentaire à l'utilisateur gestionnaire
            ]);
        }

        foreach ($films as $film) {
            Commentaire::factory(3)->create([
                'film_id' => $film->id, // On lie le commentaire au film actuel
                'user_id' => $admin->id,  // On lie le commentaire à l'utilisateur admin
            ]);
        }

    }
}
