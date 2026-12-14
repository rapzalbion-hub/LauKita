<?php
namespace App\Http\Middleware;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
class Authenticate extends Middleware {
    protected function redirectTo(Request $request): ?string {
        if ($request->expectsJson()) {
            return null;
        }

        if ($request->is('cart', 'cart/*', 'checkout', 'checkout/*', 'payment/*', 'orders/*')) {
            $request->session()->flash('info', 'Silakan masuk atau daftar akun pelanggan terlebih dahulu untuk memesan katering.');
            if (! $request->isMethod('GET')) {
                $request->session()->put('url.intended', route('checkout.index'));
            }
        }

        return route('login');
    }
}
