<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jury;
use Laravel\Scout\Searchable;

class Memoire extends Model
{
    protected $fillable = [
        'titre',
        'resume',
        'annee',
        'langue',
        'statut',
        'visibilite',
        'fichier_pdf',
        'date_depot',
        'date_validation',
        'etudiant_id',
        'enseignant_id',
        'filiere_id',
    ];

    protected $casts = [
        'date_depot'      => 'date',
        'date_validation' => 'date',
    ];

    // ── Constantes pour éviter les "magic strings" ────────────
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_VALIDE     = 'valide';
    const STATUT_REJETE     = 'rejete';
    const STATUT_PUBLIE     = 'publie';

    const VISIBILITE_PUBLIC    = 'public';
    const VISIBILITE_PRIVE     = 'prive';
    const VISIBILITE_RESTREINT = 'restreint';

    // ── Relations ────────────────────────────────────────────

    // L'étudiant auteur de ce mémoire
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    // L'enseignant encadreur de ce mémoire
    public function encadreur()
    {
        return $this->belongsTo(Enseignant::class, 'enseignant_id');
    }

    // La filière de ce mémoire
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    // Mots-clés associés (N-N)
    public function motsCles()
    {
        return $this->belongsToMany(MotCle::class, 'memoire_mot_cle', 'memoire_id', 'mot_cle_id');
    }

    // Toutes les versions de ce mémoire
    public function versions()
    {
        return $this->hasMany(Version::class);
    }

    // La dernière version
    public function derniereVersion()
    {
        return $this->hasOne(Version::class)->latestOfMany('numero');
    }

    // La décision de validation
    public function validation()
    {
        return $this->hasOne(Validation::class);
    }

    // Membres du jury (N-N)
    public function jury()
    {
        return $this->belongsToMany(Enseignant::class, 'jury', 'memoire_id', 'enseignant_id')
                    ->using(Jury::class)
                    ->withPivot('role_jury');
    }

    // ── Scopes (filtres réutilisables) ────────────────────────

    // Récupérer uniquement les mémoires publiés
    public function scopePublie($query)
    {
        return $query->where('statut', self::STATUT_PUBLIE);
    }

    // Récupérer les mémoires en attente de validation
    public function scopeEnAttente($query)
    {
        return $query->where('statut', self::STATUT_EN_ATTENTE);
    }

    // Filtrer par filière
    public function scopeDeFiliere($query, $filiereId)
    {
        return $query->where('filiere_id', $filiereId);
    }

    // Filtrer par année
    public function scopeDeAnnee($query, $annee)
    {
        return $query->where('annee', $annee);
    }

    use Searchable;
    // ── Indexation Scout/TNTSearch ────────────────────────────

    // Définit les champs indexés pour la recherche
    public function toSearchableArray(): array
    {
        return [
            'id'      => $this->id,
            'titre'   => $this->titre,
            'resume'  => $this->resume,
            'annee'   => $this->annee,
            'langue'  => $this->langue,
        ];
    }

    // On n'indexe que les mémoires publiés
    public function shouldBeSearchable(): bool
    {
        return $this->statut === self::STATUT_PUBLIE;
    }


}
