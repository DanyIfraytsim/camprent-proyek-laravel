<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
            'role' => Role::Customer,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('rentals.index')->with('success', 'Akun berhasil dibuat. Selamat datang di CampRent.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    
    public function showEmployeeLogin(): View
    {
        return view('auth.login', ['portal' => 'employee']);
    }

    public function showAdminLogin(): View
    {
        return view('auth.login', ['portal' => 'admin']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $portal = $request->validate(['portal' => ['nullable', 'in:admin,employee']])['portal'] ?? null;
        if ($portal) $credentials['role'] = $portal;

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        $request->session()->regenerate();   

        $user = $request->user();

        return $user->isStaff()
            ? redirect()->route('admin.dashboard')
            : redirect()->intended(route('rentals.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda sudah keluar.');
    }
}
