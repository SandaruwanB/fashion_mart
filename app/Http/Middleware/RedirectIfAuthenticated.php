<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()){
            $user = Auth::user();

            if ($request->is('admin/dashboard') && $user->role->name === 'admin') {
                return $next($request);
            } else{
                return $next($request);
            }

            switch ($user->role->name) {
                case 'admin':
                    return redirect('admin/dashboard');
                default :
                    return 0;
            }
        }
        return $next($request);
    }
}
