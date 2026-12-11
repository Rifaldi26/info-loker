<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate(); // cegah session fixation

        return redirect()->intended($this->homeFor(Auth::user()));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'in:applicant,company'],
            'name' => ['required', 'string', 'max:100'],
            'company_name' => ['required_if:role,company', 'nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'], // di-hash otomatis oleh cast "hashed"
                'role' => $data['role'],
            ]);

            if ($data['role'] === 'company') {
                Company::create(['user_id' => $user->id, 'name' => $data['company_name']]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $msg = $user->role === 'company'
            ? 'Akun dibuat. Perusahaan Anda menunggu verifikasi admin sebelum dapat memasang lowongan.'
            : 'Selamat datang! Akun berhasil dibuat.';

        return redirect($this->homeFor($user))->with('success', $msg);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function homeFor(User $user): string
    {
        return match ($user->role) {
            'admin' => route('admin.dashboard'),
            'company' => route('company.dashboard'),
            default => route('home'),
        };
    }
}
