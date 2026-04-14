<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'establishment_code' => ['required', 'string'],
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('establishment_code', $credentials['establishment_code'])
            ->where('login', $credentials['login'])
            ->first();

        if (! $user || $user->role === 'super_admin') {
            return back()->withErrors([
                'login' => 'Les identifiants sont incorrects.',
            ])->onlyInput('establishment_code', 'login');
        }

        if ($user->is_blocked) {
            return back()->withErrors([
                'login' => "Votre compte est bloqué. Veuillez contacter l'administrateur.",
            ]);
        }

        if ($user->organization && $user->organization->is_blocked) {
            return back()->withErrors([
                'login' => "Votre établissement est bloqué. Veuillez contacter l'administrateur.",
            ]);
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'login' => 'Les identifiants sont incorrects.',
            ])->onlyInput('establishment_code', 'login');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'establishment_code' => ['required', 'string', 'max:255'],
            'organization_name' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'login' => ['required', 'string', 'max:255', 'unique:users,login'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $organization = Organization::firstOrCreate(
            ['code' => $data['establishment_code']],
            ['name' => $data['organization_name']]
        );

        $user = User::create([
            'establishment_code' => $data['establishment_code'],
            'organization_id' => $organization->id,
            'name' => $data['name'],
            'login' => $data['login'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function showAdminLoginForm()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])
            ->where('role', 'super_admin')
            ->first();

        if (! $user || $user->is_blocked) {
            return back()->withErrors([
                'email' => 'Identifiants administrateur invalides.',
            ])->onlyInput('email');
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Identifiants administrateur invalides.',
            ])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/admin/organizations');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

