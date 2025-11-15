<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInstalled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if app is installed
        $isInstalled = config('app.installed', false) === true ||
                      config('app.installed', 'false') === 'true';

        // If not installed and not accessing installer, redirect to installer
        if (!$isInstalled && !$request->is('install.php') && file_exists(public_path('install.php'))) {
            return redirect('/install.php');
        }

        // If installed and accessing installer, redirect to home
        if ($isInstalled && $request->is('install.php')) {
            return redirect('/');
        }

        return $next($request);
    }
}
