<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfInstalled
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isInstalled = file_exists(storage_path('app/installed.txt'));
        // Allow setup route, Livewire AJAX, Boost logger, and Vite asset requests
        $allowed = $request->is('setup')
                 || $request->is('livewire*')
                 || $request->is('_boost/*')
                 || $request->is('vite/*');

        if (! $isInstalled && ! $allowed) {
            return redirect('/setup');
        }

        return $next($request);
    }
}
