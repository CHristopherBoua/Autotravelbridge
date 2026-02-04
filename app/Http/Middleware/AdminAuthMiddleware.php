<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::guard('admin')->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Non authentifié',
                    'message' => 'Veuillez vous connecter pour accéder à cette ressource'
                ], 401);
            }

            return redirect()->route('admin.login');
        }

        // Vérifier si l'admin est actif
        $admin = Auth::guard('admin')->user();
        if ($admin->status !== 'active') {
            Auth::guard('admin')->logout();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Compte suspendu',
                    'message' => 'Votre compte a été suspendu. Contactez l\'administrateur.'
                ], 403);
            }

            return redirect()->route('admin.login')
                ->with('error', 'Votre compte a été suspendu. Contactez l\'administrateur.');
        }

        return $next($request);
    }
} 