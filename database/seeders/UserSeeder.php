<?php

namespace Database\Seeders;

use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $filiereInfo = Filiere::where('nom', 'Génie Informatique')->first();

        // ── ADMINISTRATEUR ────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@bibliotheque.com'],
            [
                'nom'               => 'Admin',
                'prenom'            => 'Super',
                'password'          => Hash::make('Admin@1234'),
                'role'              => 'administrateur',
                'email_verified_at' => now(),
            ]
        );

        // ── ENSEIGNANT ────────────────────────────────────────
        $userEnseignant = User::firstOrCreate(
            ['email' => 'enseignant@bibliotheque.com'],
            [
                'nom'               => 'Dupont',
                'prenom'            => 'Jean',
                'password'          => Hash::make('Enseignant@1234'),
                'role'              => 'enseignant',
                'email_verified_at' => now(),
            ]
        );

        if ($userEnseignant->wasRecentlyCreated) {
            Enseignant::create([
                'user_id'    => $userEnseignant->id,
                'grade'      => 'Maître de conférences',
                'specialite' => 'Intelligence Artificielle',
            ]);
        }

        // ── ÉTUDIANT ──────────────────────────────────────────
        $userEtudiant = User::firstOrCreate(
            ['email' => 'etudiant@bibliotheque.com'],
            [
                'nom'               => 'Martin',
                'prenom'            => 'Sophie',
                'password'          => Hash::make('Etudiant@1234'),
                'role'              => 'etudiant',
                'email_verified_at' => now(),
            ]
        );

        if ($userEtudiant->wasRecentlyCreated) {
            Etudiant::create([
                'user_id'         => $userEtudiant->id,
                'filiere_id'      => $filiereInfo->id,
                'matricule'       => 'ETU-2024-001',
                'annee_promotion' => 2024,
            ]);
        }
    }
}
