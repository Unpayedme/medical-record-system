<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSystemPassword
{
    public function handle(Request $request, Closure $next)
    {
        // Allow the unlock routes and assets
        if ($request->is('unlock') || $request->is('unlock/*') || $request->is('css/*') || $request->is('js/*')) {
            return $next($request);
        }

        if (!$request->session()->get('unlocked', false)) {
            return redirect()->route('unlock.form');
        }

        return $next($request);
    }
}
