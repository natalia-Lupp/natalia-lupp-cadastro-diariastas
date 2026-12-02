<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanManageDiaristas
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    if ($request->user()?->role === 'dashboard_only') {
        return redirect()
            ->route('dashboard')
            ->with('error', 'Seu perfil tem acesso apenas ao dashboard.');
    }

    return $next($request);
}
}
