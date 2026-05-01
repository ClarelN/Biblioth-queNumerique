<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotCle extends Model
{
    // On force le nom de table car Laravel génère "mot_cles" par défaut
    protected $table = 'mots_cles';

    protected $fillable = [
        'libelle',
    ];

    // ── Relations ─────────────────────────────────────────────
    public function memoires()
    {
        return $this->belongsToMany(
            Memoire::class,
            'memoire_mot_cle',
            'mot_cle_id',
            'memoire_id'
        );
    }
}
