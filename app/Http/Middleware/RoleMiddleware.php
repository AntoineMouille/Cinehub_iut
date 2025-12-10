<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Accepte une liste de rôles (ex: 'admin', 'gestionnaire').
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté.');
        }

        $user = Auth::user();

        // Si l'utilisateur a l'un des rôles demandés OU est 'admin' (Super Admin)
        if (in_array($user->role, $roles) || $user->role === 'admin') {
            return $next($request);
        }

        return redirect()->route('layouts.index')->with('error', 'Accès non autorisé.');
    }
}
