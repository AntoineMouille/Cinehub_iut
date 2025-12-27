<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Acteur;

class ActeurSeeder extends Seeder
{
    public function run(): void
    {
        $acteurs = [
            ['name' => 'Leonardo DiCaprio', 'date_naissance' => '1974-11-11'],
            ['name' => 'Brad Pitt', 'date_naissance' => '1963-12-18'],
            ['name' => 'Scarlett Johansson', 'date_naissance' => '1984-11-22'],
            ['name' => 'Robert De Niro', 'date_naissance' => '1943-08-17'],
            ['name' => 'Al Pacino', 'date_naissance' => '1940-04-25'],
            ['name' => 'Meryl Streep', 'date_naissance' => '1949-06-22'],
            ['name' => 'Tom Hanks', 'date_naissance' => '1956-07-09'],
            ['name' => 'Natalie Portman', 'date_naissance' => '1981-06-09'],
            ['name' => 'Denzel Washington', 'date_naissance' => '1954-12-28'],
            ['name' => 'Morgan Freeman', 'date_naissance' => '1937-06-01'],
            ['name' => 'Johnny Depp', 'date_naissance' => '1963-06-09'],
            ['name' => 'Kate Winslet', 'date_naissance' => '1975-10-05'],
            ['name' => 'Will Smith', 'date_naissance' => '1968-09-25'],
            ['name' => 'Emma Stone', 'date_naissance' => '1988-11-06'],
            ['name' => 'Viola Davis', 'date_naissance' => '1965-08-11'],
            ['name' => 'Anthony Hopkins', 'date_naissance' => '1937-12-31'],
            ['name' => 'Julia Roberts', 'date_naissance' => '1967-10-28'],
            ['name' => 'Tom Cruise', 'date_naissance' => '1962-07-03'],
            ['name' => 'Harrison Ford', 'date_naissance' => '1942-07-13'],
            ['name' => 'Charlize Theron', 'date_naissance' => '1975-08-07'],
        ];

        foreach ($acteurs as $data) {
            Acteur::firstOrCreate(
                ['name' => $data['name']],
                [
                    'date_naissance' => $data['date_naissance'],
                    'biographie' => "Super Acteur de fou."
                ]
            );
        }
    }
}
