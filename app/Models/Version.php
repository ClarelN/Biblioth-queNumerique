<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jury;

class Version extends Model
{
    protected $fillable = [
        'memoire_id',
        'numero',
        'fichier_pdf',
        'date_maj',
        'commentaire',
    ];

    protected $casts = [
        'date_maj' => 'date',
    ];

    // ── Relations ────────────────────────────────────────────
    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }
}
