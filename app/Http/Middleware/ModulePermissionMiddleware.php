<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ModulePermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $moduleSlug): Response
    {
        $user = auth()->user();
        
        // Se não estiver autenticado, redirecionar para login
        if (!$user) {
            return redirect()->route('login');
        }
        
        // Se for admin, permitir acesso
        if ($user->is_admin) {
            return $next($request);
        }
        
        // Verificar se o usuário tem permissão para o módulo
        if (!$user->modules->contains('slug', $moduleSlug)) {
            abort(403, 'Você não tem permissão para acessar este módulo.');
        }
        
        return $next($request);
    }
} 