<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMemoireRequest;
use App\Http\Requests\UpdateMemoireRequest;
use App\Models\Enseignant;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\MotCle;
use App\Models\Version;
use App\Services\PdfService;
use Illuminate\Support\Facades\DB;

class MemoireController extends Controller
{
    public function __construct(private PdfService $pdfService) {}

    // ── Liste des mémoires de l'étudiant connecté ─────────────
    public function index()
    {
        $memoires = auth()->user()->etudiant
            ->memoires()
            ->with(['filiere', 'encadreur.user', 'validation'])
            ->latest()
            ->paginate(10);

        return view('etudiant.memoires.index', compact('memoires'));
    }

    // ── Formulaire de dépôt ───────────────────────────────────
    public function create()
    {
        $enseignants = Enseignant::with('user')
            ->get()
            ->map(fn($e) => [
                'id'  => $e->id,
                'nom' => $e->user->prenom . ' ' . $e->user->nom,
            ]);

        $filieres = Filiere::orderBy('nom')->get();

        return view('etudiant.memoires.create', compact('enseignants', 'filieres'));
    }

    // ── Enregistrer le dépôt ──────────────────────────────────
    public function store(StoreMemoireRequest $request)
    {
        $fichier = $request->file('fichier_pdf');

        // Vérifier que le PDF est valide et contient du texte
        if (!$this->pdfService->estValide($fichier)) {
            return back()->withErrors(['fichier_pdf' => 'Le fichier PDF est corrompu.']);
        }

        if (!$this->pdfService->contientDuTexte($fichier)) {
            return back()->withErrors([
                'fichier_pdf' => 'Le PDF semble ne contenir que des images. Assurez-vous qu\'il contient du texte sélectionnable.'
            ]);
        }

        // Transaction : tout réussit ou tout échoue
        DB::transaction(function () use ($request, $fichier) {

            // 1. Stocker le PDF
            $chemin = $this->pdfService->stocker($fichier, $request->titre);

            // 2. Créer le mémoire
            $memoire = Memoire::create([
                'titre'         => $request->titre,
                'resume'        => $request->resume,
                'annee'         => $request->annee,
                'langue'        => $request->langue,
                'visibilite'    => $request->visibilite,
                'statut'        => Memoire::STATUT_EN_ATTENTE,
                'fichier_pdf'   => $chemin,
                'date_depot'    => now()->toDateString(),
                'etudiant_id'   => auth()->user()->etudiant->id,
                'enseignant_id' => $request->enseignant_id,
                'filiere_id'    => $request->filiere_id,
            ]);

            // 3. Créer automatiquement la version 1
            Version::create([
                'memoire_id'  => $memoire->id,
                'numero'      => 1,
                'fichier_pdf' => $chemin,
                'date_maj'    => now()->toDateString(),
                'commentaire' => 'Version initiale.',
            ]);

            // 4. Gérer les mots-clés (créer s'ils n'existent pas, puis attacher)
            $motsClesIds = collect($request->mots_cles)
                ->map(fn($libelle) => MotCle::firstOrCreate(
                    ['libelle' => strtolower(trim($libelle))]
                ))
                ->pluck('id');

            $memoire->motsCles()->sync($motsClesIds);
        });

        return redirect()
            ->route('etudiant.memoires.index')
            ->with('success', 'Votre mémoire a été déposé avec succès. Il est en attente de validation.');
    }

    // ── Détail d'un mémoire ───────────────────────────────────
    public function show(Memoire $memoire)
    {
        // Un étudiant ne peut voir que ses propres mémoires
        $this->autoriserAcces($memoire);

        $memoire->load(['filiere', 'encadreur.user', 'motsCles', 'versions', 'validation.administrateur', 'jury.user']);

        return view('etudiant.memoires.show', compact('memoire'));
    }

    // ── Nouvelle version (correction) ─────────────────────────
    public function update(UpdateMemoireRequest $request, Memoire $memoire)
    {
        $this->autoriserAcces($memoire);

        // On ne peut corriger qu'un mémoire rejeté ou en attente
        if ($memoire->statut === Memoire::STATUT_PUBLIE) {
            return back()->withErrors(['statut' => 'Un mémoire publié ne peut plus être modifié.']);
        }

        DB::transaction(function () use ($request, $memoire) {
            $fichier = $request->file('fichier_pdf');

            // Nouveau numéro de version
            $dernierNumero = $memoire->versions()->max('numero');
            $nouveauNumero = $dernierNumero + 1;

            // Stocker le nouveau PDF
            $chemin = $this->pdfService->stocker($fichier, $memoire->titre . '_v' . $nouveauNumero);

            // Créer la nouvelle version
            Version::create([
                'memoire_id'  => $memoire->id,
                'numero'      => $nouveauNumero,
                'fichier_pdf' => $chemin,
                'date_maj'    => now()->toDateString(),
                'commentaire' => $request->commentaire,
            ]);

            // Mettre à jour le fichier principal + repasser en attente
            $memoire->update([
                'fichier_pdf' => $chemin,
                'statut'      => Memoire::STATUT_EN_ATTENTE,
            ]);
        });

        return back()->with('success', 'Nouvelle version déposée. Votre mémoire est de nouveau en attente de validation.');
    }

    // ── Téléchargement sécurisé ───────────────────────────────
    public function telecharger(Memoire $memoire)
    {
        $this->autoriserAcces($memoire);
        return $this->pdfService->telecharger($memoire->fichier_pdf, $memoire->titre);
    }

    // ── Méthode privée : vérifier que l'étudiant est bien l'auteur
    private function autoriserAcces(Memoire $memoire): void
    {
        if ($memoire->etudiant->user_id !== auth()->id()) {
            abort(403, 'Ce mémoire ne vous appartient pas.');
        }
    }
}
