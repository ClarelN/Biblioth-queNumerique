<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Jury extends Pivot
{
    /*
    |--------------------------------------------------------------------------
    | Modèle Pivot — Table jury
    |--------------------------------------------------------------------------
    | On hérite de Pivot et non de Model car c'est une table intermédiaire
    | entre Enseignant et Memoire.
    | Le champ role_jury justifie l'existence de ce modèle.
    */

    public $table = 'jury';

    // Pas de timestamps sur cette table pivot
    public $timestamps = false;

    protected $fillable = [
        'enseignant_id',
        'memoire_id',
        'role_jury',
    ];

    // ── Constantes ───────────────────────────────────────────
    const ROLE_PRESIDENT   = 'president';
    const ROLE_RAPPORTEUR  = 'rapporteur';
    const ROLE_MEMBRE      = 'membre';

    // ── Relations ────────────────────────────────────────────
    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }

    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }
}
