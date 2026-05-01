<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jury;

class Etudiant extends Model
{
    protected $fillable = [
        'user_id',
        'filiere_id',
        'matricule',
        'annee_promotion',
    ];

    // ── Relations ────────────────────────────────────────────

    // Profil utilisateur de cet étudiant
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Filière à laquelle appartient cet étudiant
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    // Mémoires déposés par cet étudiant
    public function memoires()
    {
        return $this->hasMany(Memoire::class);
    }
}
