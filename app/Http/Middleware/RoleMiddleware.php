<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /*
    |--------------------------------------------------------------------------
    | RoleMiddleware
    |--------------------------------------------------------------------------
    | Vérifie que l'utilisateur connecté possède le bon rôle.
    | Usage dans les routes :
    |   ->middleware('role:administrateur')
    |   ->middleware('role:etudiant,enseignant')   ← plusieurs rôles acceptés
    */

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // L'utilisateur doit être connecté
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Non authentifié.'
                ], 401);
            }
            return redirect()->route('login');
        }

        // Le rôle de l'utilisateur doit être dans la liste autorisée
        if (!in_array(auth()->user()->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Accès refusé. Vous n\'avez pas les permissions requises.'
                ], 403);
            }
            abort(403, 'Accès refusé.');
        }

        return $next($request);
    }
}
