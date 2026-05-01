<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;

class AdminController extends Controller
{
    // ── Dashboard avec statistiques ───────────────────────────
    public function dashboard()
    {
        $stats = [
            // Compteurs globaux
            'total_memoires'      => Memoire::count(),
            'en_attente'          => Memoire::where('statut', Memoire::STATUT_EN_ATTENTE)->count(),
            'valides'             => Memoire::where('statut', Memoire::STATUT_PUBLIE)->count(),
            'rejetes'             => Memoire::where('statut', Memoire::STATUT_REJETE)->count(),
            'total_etudiants'     => User::where('role', 'etudiant')->count(),
            'total_enseignants'   => User::where('role', 'enseignant')->count(),

            // Mémoires par année
            'par_annee'           => Memoire::selectRaw('annee, COUNT(*) as total')
                                        ->groupBy('annee')
                                        ->orderByDesc('annee')
                                        ->get(),

            // Filières les plus actives
            'par_filiere'         => Filiere::withCount('memoires')
                                        ->orderByDesc('memoires_count')
                                        ->take(5)
                                        ->get(),

            // Derniers dépôts en attente
            'derniers_depots'     => Memoire::with(['etudiant.user', 'filiere'])
                                        ->where('statut', Memoire::STATUT_EN_ATTENTE)
                                        ->latest()
                                        ->take(5)
                                        ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // ── Gestion des filières ──────────────────────────────────
    public function filieres()
    {
        $filieres = Filiere::withCount('memoires', 'etudiants')->paginate(15);
        return view('admin.filieres.index', compact('filieres'));
    }

    public function creerFiliere()
    {
        return view('admin.filieres.create');
    }

    public function stockerFiliere(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'nom'         => ['required', 'string', 'max:100', 'unique:filieres,nom'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Filiere::create($request->only('nom', 'description'));

        return redirect()
            ->route('admin.filieres')
            ->with('success', 'Filière créée avec succès.');
    }

    public function modifierFiliere(Filiere $filiere)
    {
        return view('admin.filieres.edit', compact('filiere'));
    }

    public function mettreAJourFiliere(\Illuminate\Http\Request $request, Filiere $filiere)
    {
        $request->validate([
            'nom'         => ['required', 'string', 'max:100', 'unique:filieres,nom,' . $filiere->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $filiere->update($request->only('nom', 'description'));

        return redirect()
            ->route('admin.filieres')
            ->with('success', 'Filière mise à jour avec succès.');
    }

    // ── Gestion des utilisateurs ──────────────────────────────
    public function utilisateurs()
    {
        $utilisateurs = User::with(['etudiant.filiere', 'enseignant'])
            ->orderBy('role')
            ->paginate(20);

        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    public function toggleUtilisateur(User $user)
    {
        // Empêcher l'admin de se bloquer lui-même
        if ($user->id === auth()->id()) {
            return back()->withErrors(['message' => 'Vous ne pouvez pas modifier votre propre compte.']);
        }

        // On utilise email_verified_at comme indicateur d'activation
        $user->update([
            'email_verified_at' => $user->email_verified_at ? null : now(),
        ]);

        $statut = $user->email_verified_at ? 'activé' : 'désactivé';

        return back()->with('success', "Compte $statut avec succès.");
    }
}
