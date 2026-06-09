<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Cek apakah role user ada dalam daftar role yang diizinkan
        // Kita gunakan in_array karena kita mengirimkan parameter role dari Route
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 3. Jika tidak punya akses, arahkan ke dashboard atau berikan error 403
        return abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
