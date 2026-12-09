<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dipakai di checkout: pembeli yang belum login melihat alert lalu diarahkan ke login.
 */
class EnsureLoggedInWithAlert
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()
                ->guest(route('login'))
                ->with('alert', 'Anda harus login terlebih dahulu');
        }

        return $next($request);
    }
}
