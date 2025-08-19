<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Pastikan sudah login
        if (!session('user_id')) {
            return redirect('/login');
        }

        $userRole = session('user_role');

        // Jika role user tidak ada di daftar roles yang diperbolehkan
        if (!in_array($userRole, $roles)) {
            abort(403, 'Akses tidak diizinkan');
        }

        return $next($request);
    }
}
