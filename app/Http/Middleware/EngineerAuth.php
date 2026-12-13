<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EngineerAuth
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth('admin')->user();

        if (! $user || ! ($user->is_engineer ?? false)) {
            return redirect()->route('engineer.login');
        }

        return $next($request);
    }
}
