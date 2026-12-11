<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployeeType
{
    public function handle(Request $request, Closure $next, string ...$types): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            abort(403, 'Akun Anda sedang dinonaktifkan oleh Owner.');
        }

        if ($user->isOwner() || ($user->isKaryawan() && in_array($user->employee_type, $types, true))) {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki hak akses untuk membuka alur karyawan ini.');
    }
}
