<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureOrgAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (! $user || $user->role !== 'org_admin') {
            abort(403, 'Accès réservé à l\'administrateur de l\'établissement.');
        }

        if (! $user->organization_id) {
            abort(403, 'Aucun établissement associé.');
        }

        return $next($request);
    }
}
