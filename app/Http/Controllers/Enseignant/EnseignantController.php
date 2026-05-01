<?php

namespace App\Http\Controllers\Enseignant;

use App\Http\Controllers\Controller;
use App\Models\Memoire;

class EnseignantController extends Controller
{
    // ── Dashboard enseignant ──────────────────────────────────
    public function dashboard()
    {
        $enseignant = auth()->user()->enseignant;

        $stats = [
            'total_encadres' => $enseignant->memoiresEncadres()->count(),
            'en_attente'     => $enseignant->memoiresEncadres()
                                    ->where('statut', Memoire::STATUT_EN_ATTENTE)->count(),
            'publies'        => $enseignant->memoiresEncadres()
                                    ->where('statut', Memoire::STATUT_PUBLIE)->count(),
            'total_jury'     => $enseignant->memoiresJury()->count(),
        ];

        $derniersMemoires = $enseignant->memoiresEncadres()
            ->with(['etudiant.user', 'filiere', 'validation'])
            ->latest()
            ->take(5)
            ->get();

        return view('enseignant.dashboard', compact('stats', 'derniersMemoires'));
    }

    // ── Mémoires encadrés ─────────────────────────────────────
    public function memoiresEncadres()
    {
        $memoires = auth()->user()->enseignant
            ->memoiresEncadres()
            ->with(['etudiant.user', 'filiere', 'validation', 'motsCles'])
            ->latest()
            ->paginate(15);

        return view('enseignant.memoires.encadres', compact('memoires'));
    }

    // ── Mémoires où l'enseignant est jury ─────────────────────
    public function memoiresJury()
    {
        $memoires = auth()->user()->enseignant
            ->memoiresJury()
            ->with(['etudiant.user', 'filiere'])
            ->latest()
            ->paginate(15);

        return view('enseignant.memoires.jury', compact('memoires'));
    }

    // ── Détail d'un mémoire encadré ───────────────────────────
    public function show(Memoire $memoire)
    {
        $enseignant = auth()->user()->enseignant;

        // L'enseignant peut voir seulement ses mémoires encadrés ou jury
        $aAcces = $memoire->enseignant_id === $enseignant->id
            || $memoire->jury()->where('enseignant_id', $enseignant->id)->exists();

        if (!$aAcces) {
            abort(403, 'Vous n\'avez pas accès à ce mémoire.');
        }

        $memoire->load([
            'etudiant.user',
            'filiere',
            'motsCles',
            'versions',
            'validation',
            'jury.user',
        ]);

        return view('enseignant.memoires.show', compact('memoire'));
    }
}
