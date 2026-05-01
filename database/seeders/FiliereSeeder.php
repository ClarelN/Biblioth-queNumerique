<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            ['nom' => 'Génie Informatique',       'description' => 'Développement logiciel, réseaux et systèmes'],
            ['nom' => 'Génie Civil',               'description' => 'Construction, structures et infrastructures'],
            ['nom' => 'Génie Électrique',          'description' => 'Électronique, électrotechnique et automatique'],
            ['nom' => 'Gestion des Entreprises',   'description' => 'Management, finance et entrepreneuriat'],
            ['nom' => 'Télécommunications',        'description' => 'Réseaux mobiles, fibre optique et protocoles'],
        ];

        foreach ($filieres as $filiere) {
            Filiere::firstOrCreate(['nom' => $filiere['nom']], $filiere);
        }
    }
}
