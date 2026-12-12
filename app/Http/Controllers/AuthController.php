<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ], [
            'identifier.required' => 'Masukkan email atau nomor HP.',
            'password.required' => 'Masukkan kata sandi.',
        ]);

        $identifier = trim($data['identifier']);
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $field = $isEmail ? 'email' : 'phone';
        $value = $isEmail ? strtolower($identifier) : preg_replace('/[\s\-]/', '', $identifier);

        if (Auth::attempt([$field => $value, 'password' => $data['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['identifier' => 'Email/nomor HP atau kata sandi salah.'])
            ->onlyInput('identifier');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $rawIdentifier = trim((string) $request->input('identifier'));
        $isEmail = filter_var($rawIdentifier, FILTER_VALIDATE_EMAIL) !== false;
        $normalized = $isEmail ? strtolower($rawIdentifier) : preg_replace('/[\s\-]/', '', $rawIdentifier);

        $request->merge([
            'email' => $isEmail ? $normalized : null,
            'phone' => $isEmail ? null : $normalized,
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'identifier' => ['required', 'string', 'max:100', function ($attr, $value, $fail) use ($isEmail, $normalized) {
                if (! $isEmail && ! preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $normalized)) {
                    $fail('Masukkan email atau nomor HP yang valid (contoh: 0812xxxxxxxx).');
                }
            }],
            'email' => ['nullable', 'email', Rule::unique('admin', 'email')],
            'phone' => ['nullable', 'string', Rule::unique('admin', 'phone')],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Masukkan nama lengkap.',
            'identifier.required' => 'Masukkan email atau nomor HP.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'phone.unique' => 'Nomor HP ini sudah terdaftar. Silakan masuk.',
            'password.required' => 'Masukkan kata sandi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $username = substr($data['email'] ?: $data['phone'], 0, 50);

        $user = User::create([
            'nama_admin' => $data['name'],
            'username' => $username,
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
            'is_admin' => false,
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Pendaftaran berhasil. Selamat datang, ' . $user->name . '!');
    }

    public function account(Request $request)
    {
        $user = $request->user();
        $contacts = array_values(array_filter([$user->email, $user->phone]));
        $donations = empty($contacts)
            ? collect()
            : Donation::with(['program', 'donor', 'paymentProof'])
                ->whereHas('donor', fn ($q) => $q->whereIn('kontak', $contacts))
                ->latest('id_donasi')
                ->get();

        return view('auth.account', compact('user', 'donations'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
