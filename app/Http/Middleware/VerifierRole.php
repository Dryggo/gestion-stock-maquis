<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifierRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $utilisateur = $request->user();
        if (! $utilisateur || ! in_array($utilisateur->role, $roles, true)) {
            abort(403, 'Accès refusé.');
        }
        return $next($request);
    }
}
