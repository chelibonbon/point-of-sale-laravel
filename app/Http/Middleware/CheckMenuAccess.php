<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\MenuAccess;
use Illuminate\Support\Facades\Auth;

class CheckMenuAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $menuName
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $menuName)
    {
        $user = Auth::user();
        
        // Superadmin has access to everything
        if ($user->role === 'superadmin') {
            return $next($request);
        }

        // Check if the user's role has access to the requested menu
        if (!MenuAccess::hasAccess($user->role, $menuName)) {
            if ($menuName === 'dashboard') {
                // Return 404 for dashboard access denied
                abort(404);
            }
            
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized', 'message' => 'Anda tidak memiliki akses ke menu ini.'], 403);
            }
            
            return redirect()->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke menu ini.');
        }

        return $next($request);
    }
}
