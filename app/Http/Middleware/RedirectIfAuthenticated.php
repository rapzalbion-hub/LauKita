<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                if ($user->isOwner()) {
                    return redirect()->route('owner.dashboard');
                }
                if ($user->isJuruMasak()) {
                    return redirect()->route('kitchen.dashboard');
                }
                if ($user->isKaryawan()) {
                    return redirect()->route('employee.dashboard');
                }

                return redirect()->route('customer.orders.index');
            }
        }

        return $next($request);
    }
}
