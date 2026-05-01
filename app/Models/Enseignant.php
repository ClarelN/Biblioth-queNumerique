<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jury;

class Enseignant extends Model
{
    protected $fillable = [
        'user_id',
        'grade',
        'specialite',
    ];

    // ── Relations ────────────────────────────────────────────

    // Profil utilisateur de cet enseignant
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Mémoires que cet enseignant encadre
    public function memoiresEncadres()
    {
        return $this->hasMany(Memoire::class);
    }

    // Mémoires dont cet enseignant est membre du jury
public function memoiresJury()
    {
        return $this->belongsToMany(Memoire::class, 'jury', 'enseignant_id', 'memoire_id')
                    ->using(Jury::class)
                    ->withPivot('role_jury');
    }
}
