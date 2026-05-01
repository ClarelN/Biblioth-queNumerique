<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── JWT : méthodes obligatoires ───────────────────────────

    // Clé unique qui identifie l'utilisateur dans le token JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Données supplémentaires encodées dans le token JWT
    public function getJWTCustomClaims(): array
    {
        return [
            'role'   => $this->role,
            'nom'    => $this->nom,
            'prenom' => $this->prenom,
        ];
    }

    // ── Helpers de rôle ──────────────────────────────────────
    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    public function isEnseignant(): bool
    {
        return $this->role === 'enseignant';
    }

    public function isAdministrateur(): bool
    {
        return $this->role === 'administrateur';
    }

    // ── Relations ────────────────────────────────────────────
    public function etudiant()
    {
        return $this->hasOne(Etudiant::class);
    }

    public function enseignant()
    {
        return $this->hasOne(Enseignant::class);
    }

    public function validations()
    {
        return $this->hasMany(Validation::class);
    }
}
