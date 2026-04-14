<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserHasOrganization
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->user()->organization_id) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être rattaché à un établissement pour accéder à cette page.');
        }

        return $next($request);
    }
}
