<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roles = 'admin'): Response
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, explode(',', $roles))) {
            return redirect()->back()->withErrors(['email' => 'You are not authorized to access this resource.']);
        }

        return $next($request);
    }
}
