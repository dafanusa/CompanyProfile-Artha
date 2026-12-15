<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperAdmin
{
    /**
     * Allow access only to Super Admin users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user || ! $user->is_active || ! $user->isSuperAdmin()) {
            abort(403, 'Akses ditolak. Menu ini hanya dapat diakses oleh Super Admin.');
        }

        return $next($request);
    }
}
