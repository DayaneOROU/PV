<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    /**
     * Gère une requête entrante.
     * On accepte plusieurs rôles en paramètres (ex: role:admin,chef_departement)
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Si pas connecté, on redirige
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // 2. Si le compte est désactivé
        if (!$request->user()->actif) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Votre compte a été désactivé.']);
        }

        // 3. On vérifie si le rôle de l'utilisateur fait partie de la liste
        if (!in_array($request->user()->role->code, $roles)) {
            abort(403, 'Accès non autorisé. Vous n\'avez pas les permissions nécessaires.');
        }

        return $next($request);
    }
}