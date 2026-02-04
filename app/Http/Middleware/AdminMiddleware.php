<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pour simplifier, on utilise une clé secrète dans l'URL
        // En production, il faudrait une vraie authentification
        $adminKey = $request->query('key') || $request->header('X-Admin-Key');
        
        if ($adminKey !== config('app.admin_key', 'autotravel2024')) {
            return response('Accès non autorisé', 403);
        }
        
        return $next($request);
    }
} 