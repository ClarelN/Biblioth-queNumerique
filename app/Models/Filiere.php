<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use App\Models\Jury;

class Filiere extends Model
{
    protected $fillable = [
        'nom',
        'description',
    ];

    // ── Relations ────────────────────────────────────────────
    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }

    public function memoires()
    {
        return $this->hasMany(Memoire::class);
    }
}
