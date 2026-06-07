<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->role === 'blocked') {
        abort(403, 'Votre compte a été bloqué. Contactez l\'administrateur.');
    }

    if (!auth()->user()->isAdmin()) {
        abort(403, 'Accès refusé.');
    }

    return $next($request);
}
}