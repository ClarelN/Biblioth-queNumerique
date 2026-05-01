<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ValiderMemoireRequest;
use App\Models\Memoire;
use App\Models\Validation;
use App\Notifications\MemoireValideNotification;
use App\Notifications\MemoireRejeteNotification;
use Illuminate\Support\Facades\DB;

class ValidationController extends Controller
{
    // ── Liste des mémoires en attente ─────────────────────────
    public function index()
    {
        $memoires = Memoire::with(['etudiant.user', 'etudiant.filiere', 'encadreur.user', 'motsCles', 'versions'])
            ->where('statut', Memoire::STATUT_EN_ATTENTE)
            ->latest()
            ->paginate(15);

        return view('admin.validations.index', compact('memoires'));
    }

    // ── Détail d'un mémoire à valider ─────────────────────────
    public function show(Memoire $memoire)
    {
        $memoire->load([
            'etudiant.user',
            'etudiant.filiere',
            'encadreur.user',
            'motsCles',
            'versions',
            'jury.user',
        ]);

        return view('admin.validations.show', compact('memoire'));
    }

    // ── Traiter la décision ───────────────────────────────────
    public function decider(ValiderMemoireRequest $request, Memoire $memoire)
    {
        // Le mémoire doit être en attente
        if ($memoire->statut !== Memoire::STATUT_EN_ATTENTE) {
            return back()->withErrors([
                'statut' => 'Ce mémoire a déjà été traité.'
            ]);
        }

        DB::transaction(function () use ($request, $memoire) {

            $estApprouve = $request->decision === 'approuve';

            // 1. Enregistrer la validation
            Validation::updateOrCreate(
                ['memoire_id' => $memoire->id],
                [
                    'user_id'       => auth()->id(),
                    'decision'      => $request->decision,
                    'commentaire'   => $request->commentaire,
                    'date_decision' => now()->toDateString(),
                ]
            );

            // 2. Mettre à jour le statut du mémoire
            $memoire->update([
                'statut'           => $estApprouve
                                        ? Memoire::STATUT_PUBLIE
                                        : Memoire::STATUT_REJETE,
                'date_validation'  => now()->toDateString(),
            ]);

            // 3. Notifier l'étudiant par email et en base
            $etudiantUser = $memoire->etudiant->user;

            if ($estApprouve) {
                $etudiantUser->notify(new MemoireValideNotification($memoire));
            } else {
                $etudiantUser->notify(
                    new MemoireRejeteNotification($memoire, $request->commentaire)
                );
            }
        });

        $message = $request->decision === 'approuve'
            ? 'Mémoire approuvé et publié avec succès.'
            : 'Mémoire rejeté. L\'étudiant a été notifié.';

        return redirect()
            ->route('admin.validations.index')
            ->with('success', $message);
    }

    // ── Historique de toutes les décisions ────────────────────
    public function historique()
    {
        $validations = Validation::with([
                'memoire.etudiant.user',
                'memoire.filiere',
                'administrateur',
            ])
            ->latest()
            ->paginate(20);

        return view('admin.validations.historique', compact('validations'));
    }

    // ── Télécharger un PDF pour review ────────────────────────
    public function telecharger(Memoire $memoire)
    {
        $pdfService = app(\App\Services\PdfService::class);
        return $pdfService->telecharger($memoire->fichier_pdf, $memoire->titre);
    }
}
