<?php

namespace App\Http\Middleware;

use App\Support\SiteSettings;
use Closure;
use Illuminate\Http\Request;

class CustomerAccountsEnabled
{
    public function handle(Request $request, Closure $next)
    {
        $settings = SiteSettings::current();

        if ($settings && !($settings->enable_customer_accounts ?? false)) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
