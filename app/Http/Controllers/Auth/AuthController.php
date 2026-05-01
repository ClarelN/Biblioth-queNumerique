<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    // ────────────────────────────────────────────────────────
    //  WEB — Sanctum (interface Blade)
    // ────────────────────────────────────────────────────────

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email ou mot de passe incorrect.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        // Redirection selon le rôle
        return match (Auth::user()->role) {
            'administrateur' => redirect()->route('admin.dashboard'),
            'enseignant'     => redirect()->route('enseignant.dashboard'),
            default          => redirect()->route('etudiant.dashboard'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ────────────────────────────────────────────────────────
    //  API — JWT (REST API)
    // ────────────────────────────────────────────────────────

    // POST /api/auth/register
    public function apiRegister(Request $request)
    {
        $validated = $request->validate([
            'nom'             => ['required', 'string', 'max:100'],
            'prenom'          => ['required', 'string', 'max:100'],
            'email'           => ['required', 'email', 'unique:users,email'],
            'password'        => ['required', Password::min(8)->letters()->numbers()],
            'role'            => ['required', 'in:etudiant,enseignant'],
            // Champs étudiant
            'matricule'       => ['required_if:role,etudiant', 'string', 'max:50'],
            'annee_promotion' => ['required_if:role,etudiant', 'integer'],
            'filiere_id'      => ['required_if:role,etudiant', 'exists:filieres,id'],
            // Champs enseignant
            'grade'           => ['nullable', 'string', 'max:100'],
            'specialite'      => ['nullable', 'string', 'max:150'],
        ]);

        // Créer l'utilisateur de base
        $user = User::create([
            'nom'      => $validated['nom'],
            'prenom'   => $validated['prenom'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ]);

        // Créer le profil selon le rôle
        if ($validated['role'] === 'etudiant') {
            Etudiant::create([
                'user_id'         => $user->id,
                'filiere_id'      => $validated['filiere_id'],
                'matricule'       => $validated['matricule'],
                'annee_promotion' => $validated['annee_promotion'],
            ]);
        } elseif ($validated['role'] === 'enseignant') {
            Enseignant::create([
                'user_id'    => $user->id,
                'grade'      => $validated['grade'] ?? null,
                'specialite' => $validated['specialite'] ?? null,
            ]);
        }

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'Compte créé avec succès.',
            'user'    => $user,
            'token'   => $token,
        ], 201);
    }

    // POST /api/auth/login
    public function apiLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    'message' => 'Email ou mot de passe incorrect.'
                ], 401);
            }
        } catch (JWTException $e) {
            return response()->json([
                'message' => 'Impossible de créer le token.'
            ], 500);
        }

        return response()->json([
            'token'      => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
            'user'       => auth()->user(),
        ]);
    }

    // POST /api/auth/logout
    public function apiLogout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());
        return response()->json(['message' => 'Déconnexion réussie.']);
    }

    // POST /api/auth/refresh
    public function apiRefresh()
    {
        try {
            $token = JWTAuth::refresh(JWTAuth::getToken());
            return response()->json([
                'token'      => $token,
                'token_type' => 'bearer',
                'expires_in' => config('jwt.ttl') * 60,
            ]);
        } catch (JWTException $e) {
            return response()->json([
                'message' => 'Token invalide ou expiré.'
            ], 401);
        }
    }

    // GET /api/auth/me
    public function apiMe()
    {
        $user = auth('api')->user();
        $profil = null;

        if ($user->isEtudiant()) {
            $profil = $user->etudiant()->with('filiere')->first();
        } elseif ($user->isEnseignant()) {
            $profil = $user->enseignant;
        }

        return response()->json([
            'user'   => $user,
            'profil' => $profil,
        ]);
    }
}
