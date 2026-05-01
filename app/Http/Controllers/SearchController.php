<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\MotCle;
use App\Models\Enseignant;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SearchController
    |--------------------------------------------------------------------------
    | Gère la recherche publique et les consultations de mémoires.
    | La recherche respecte la visibilité :
    |   public     → accessible à tous
    |   restreint  → connectés uniquement
    |   prive      → auteur et admin uniquement
    */

    // ── Page de recherche principale ──────────────────────────
    public function index(Request $request)
    {
        $query       = $request->input('q', '');
        $filiereId   = $request->input('filiere');
        $annee       = $request->input('annee');
        $encadreurId = $request->input('encadreur');
        $langue      = $request->input('langue');
        $motCle      = $request->input('mot_cle');

        // Construire la requête de base
        $memoiresQuery = Memoire::with([
                'etudiant.user',
                'encadreur.user',
                'filiere',
                'motsCles',
            ])
            ->where('statut', Memoire::STATUT_PUBLIE)
            ->where(function ($q) {
                // Filtrer selon la visibilité et l'état de connexion
                if (auth()->check()) {
                    $q->where('visibilite', 'public')
                      ->orWhere('visibilite', 'restreint');

                    // L'étudiant peut voir ses propres mémoires privés
                    if (auth()->user()->isEtudiant()) {
                        $q->orWhere(function ($sq) {
                            $sq->where('visibilite', 'prive')
                               ->where('etudiant_id', auth()->user()->etudiant->id);
                        });
                    }

                    // L'admin voit tout
                    if (auth()->user()->isAdministrateur()) {
                        $q->orWhere('visibilite', 'prive');
                    }
                } else {
                    // Non connecté : seulement les publics
                    $q->where('visibilite', 'public');
                }
            });

        // ── Recherche textuelle (TNTSearch) ───────────────────
        if (!empty($query)) {
            $ids = Memoire::search($query)->keys();
            $memoiresQuery->whereIn('id', $ids);
        }

        // ── Filtres ───────────────────────────────────────────
        if ($filiereId) {
            $memoiresQuery->where('filiere_id', $filiereId);
        }

        if ($annee) {
            $memoiresQuery->where('annee', $annee);
        }

        if ($encadreurId) {
            $memoiresQuery->where('enseignant_id', $encadreurId);
        }

        if ($langue) {
            $memoiresQuery->where('langue', $langue);
        }

        if ($motCle) {
            $memoiresQuery->whereHas('motsCles', function ($q) use ($motCle) {
                $q->where('libelle', 'like', '%' . $motCle . '%');
            });
        }

        $memoires = $memoiresQuery->latest()->paginate(12)->withQueryString();

        // ── Données pour les filtres ──────────────────────────
        $filieres    = Filiere::orderBy('nom')->get();
        $enseignants = Enseignant::with('user')->get();
        $annees      = Memoire::where('statut', Memoire::STATUT_PUBLIE)
                               ->distinct()
                               ->orderByDesc('annee')
                               ->pluck('annee');
        $langues     = Memoire::where('statut', Memoire::STATUT_PUBLIE)
                               ->distinct()
                               ->pluck('langue');
        $motsCles    = MotCle::orderBy('libelle')->get();

        return view('search.index', compact(
            'memoires', 'filieres', 'enseignants',
            'annees', 'langues', 'motsCles', 'query'
        ));
    }

    // ── Page de détail d'un mémoire ───────────────────────────
    public function show(Memoire $memoire)
    {
        // Vérifier les droits d'accès selon la visibilité
        $this->verifierAccesConsultation($memoire);

        $memoire->load([
            'etudiant.user',
            'etudiant.filiere',
            'encadreur.user',
            'motsCles',
            'versions',
            'validation.administrateur',
            'jury.user',
        ]);

        // Mémoires similaires (même filière, même mots-clés)
        $similaires = Memoire::with(['etudiant.user', 'filiere'])
            ->where('statut', Memoire::STATUT_PUBLIE)
            ->where('visibilite', 'public')
            ->where('id', '!=', $memoire->id)
            ->where(function ($q) use ($memoire) {
                $q->where('filiere_id', $memoire->filiere_id)
                  ->orWhereHas('motsCles', function ($sq) use ($memoire) {
                      $sq->whereIn('libelle', $memoire->motsCles->pluck('libelle'));
                  });
            })
            ->take(4)
            ->get();

        return view('search.show', compact('memoire', 'similaires'));
    }

    // ── Téléchargement sécurisé ───────────────────────────────
    public function telecharger(Memoire $memoire)
    {
        $this->verifierAccesConsultation($memoire);

        $pdfService = app(\App\Services\PdfService::class);
        return $pdfService->telecharger($memoire->fichier_pdf, $memoire->titre);
    }

    // ── Export bibliographique ────────────────────────────────
    public function exporter(Memoire $memoire, string $format)
    {
        $this->verifierAccesConsultation($memoire);

        $auteur = $memoire->etudiant->user;

        return match ($format) {
            'apa'     => $this->exporterAPA($memoire, $auteur),
            'bibtex'  => $this->exporterBibTeX($memoire, $auteur),
            default   => abort(404, 'Format non supporté.')
        };
    }

    // ── Format APA ────────────────────────────────────────────
    private function exporterAPA(Memoire $memoire, $auteur): \Illuminate\Http\Response
    {
        $reference = sprintf(
            "%s, %s. (%d). %s [Mémoire de fin d'études, %s]. Bibliothèque numérique institutionnelle.",
            $auteur->nom,
            $auteur->prenom,
            $memoire->annee,
            $memoire->titre,
            $memoire->filiere->nom
        );

        return response($reference, 200, [
            'Content-Type'        => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="reference_apa.txt"',
        ]);
    }

    // ── Format BibTeX ─────────────────────────────────────────
    private function exporterBibTeX(Memoire $memoire, $auteur): \Illuminate\Http\Response
    {
        $cle = strtolower($auteur->nom) . $memoire->annee;

        $bibtex = "@mastersthesis{{$cle},\n"
            . "  author  = {{$auteur->prenom} {$auteur->nom}},\n"
            . "  title   = {{$memoire->titre}},\n"
            . "  school  = {" . $memoire->filiere->nom . "},\n"
            . "  year    = {" . $memoire->annee . "},\n"
            . "  language = {" . $memoire->langue . "},\n"
            . "  note    = {Mémoire de fin d'études}\n"
            . "}";

        return response($bibtex, 200, [
            'Content-Type'        => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="reference.bib"',
        ]);
    }

    // ── Vérificateur d'accès ──────────────────────────────────
    private function verifierAccesConsultation(Memoire $memoire): void
    {
        if ($memoire->statut !== Memoire::STATUT_PUBLIE) {
            abort(404, 'Ce mémoire n\'est pas disponible.');
        }

        if ($memoire->visibilite === 'restreint' && !auth()->check()) {
            abort(403, 'Vous devez être connecté pour consulter ce mémoire.');
        }

        if ($memoire->visibilite === 'prive') {
            if (!auth()->check()) {
                abort(403, 'Accès refusé.');
            }

            $user = auth()->user();
            $estAuteur = $user->isEtudiant()
                && $memoire->etudiant->user_id === $user->id;

            if (!$estAuteur && !$user->isAdministrateur()) {
                abort(403, 'Ce mémoire est privé.');
            }
        }
    }
}
