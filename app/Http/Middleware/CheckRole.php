<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($role === 'admin' && ! $user->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Access denied. Admin privileges required.');
        }

        if ($role === 'student' && ! $user->isStudent()) {
            return redirect()->route('admin.dashboard')->with('error', 'Access denied. Student privileges required.');
        }

        return $next($request);
    }
}
