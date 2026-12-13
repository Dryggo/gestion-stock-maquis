<?php

namespace App\Http\Middleware;

use App\Support\Demo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BloquerEnDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        $nom = $request->route()?->getName();
        $actions = config('demo.actions_bloquees');

        if (Demo::actif() && $nom !== null && array_key_exists($nom, $actions)) {
            return back()->with(
                'erreur',
                "« {$actions[$nom]} » est désactivé en mode démonstration : cela pourrait modifier ou supprimer des données utilisées par les autres visiteurs. Installe le projet en local pour tester cette fonction."
            );
        }

        return $next($request);
    }
}
