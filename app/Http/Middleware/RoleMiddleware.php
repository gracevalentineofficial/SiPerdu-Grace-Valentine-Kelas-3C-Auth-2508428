<?php
 
namespace App\Http\Middleware;
 
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
 
class RoleMiddleware
{
    /**
     * Meloloskan request hanya jika role pengguna sama dengan
     * role yang ditulis pada route, misalnya middleware('role:admin').
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! in_array($request->user()->role, $roles)) {
            abort(403);
        }
    
        return $next($request);
    }

}
