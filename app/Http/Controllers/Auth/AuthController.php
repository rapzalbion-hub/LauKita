<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();
        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Owner.',
            ]);
        }

        AuditLog::record('auth.login', "Pengguna {$user->name} ({$user->role}) berhasil masuk.", $user, null, null, $user->id);

        return $this->redirectByRole($user);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => 'pelanggan',
            'job_title' => 'Pelanggan',
            'is_active' => true,
            'password' => Hash::make($validated['password']),
        ]);

        try {
            $user->assignRole('pelanggan');
        } catch (\Throwable) {
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('success', 'Akun pelanggan berhasil dibuat.');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::record('auth.logout', "Pengguna {$user->name} keluar dari sistem.", $user, null, null, $user->id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function redirectDashboard()
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        return $this->redirectByRole($user);
    }

    protected function redirectByRole(User $user)
    {
        if ($user->isOwner()) {
            return redirect()->route('owner.dashboard');
        }
        if ($user->isJuruMasak()) {
            return redirect()->route('kitchen.dashboard');
        }
        if ($user->isKaryawan()) {
            return redirect()->route('employee.dashboard');
        }

        return redirect()->intended(route('home'));
    }
}
