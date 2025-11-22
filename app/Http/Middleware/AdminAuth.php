<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('is_admin') && !auth('admin')->check()) {
            return redirect()->route('login'); // wire this route if you implement admin auth
        }
        return $next($request);
    }
}
