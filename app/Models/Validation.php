<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jury;

class Validation extends Model
{
    protected $fillable = [
        'memoire_id',
        'user_id',
        'decision',
        'commentaire',
        'date_decision',
    ];

    protected $casts = [
        'date_decision' => 'date',
    ];

    // ── Relations ────────────────────────────────────────────

    // Le mémoire concerné par cette validation
    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }

    // L'administrateur qui a pris la décision
    public function administrateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
