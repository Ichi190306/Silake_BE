<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->is_admin) {
            if ($request->expectsJson()) {
                abort(403);
            }

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Silakan login sebagai administrator untuk mengakses halaman ini.']);
        }

        return $next($request);
    }
}
