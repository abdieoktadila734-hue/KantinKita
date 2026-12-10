<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterMuridRequest;
use App\Models\Murid;
use App\Models\PengelolaKantin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Arahkan pengguna ke halaman sesuai perannya.
    public function home(): RedirectResponse
    {
        return $this->redirectIfAuthenticated() ?? redirect()->route('login');
    }

    // Tampilkan form masuk kalau pengguna belum login.
    public function showLogin(): View|RedirectResponse
    {
        if ($redirect = $this->redirectIfAuthenticated()) {
            return $redirect;
        }

        return view('auth.login');
    }

    // Cek data login dan batas percobaan, lalu arahkan pengguna sesuai perannya.
    public function login(LoginRequest $request): RedirectResponse
    {
        $identifier = trim($request->string('identifier')->toString());
        $password = $request->string('password')->toString();
        $remember = $request->boolean('remember');

        // Batasin percobaan login maksimal 5 kali per akun + IP dalam 60 detik
        $throttleKey = $this->throttleKey('login', $identifier, $request);

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('identifier', 'remember'))
                ->withErrors([
                    'identifier' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
                ]);
        }

        // Keluarkan sesi peran lain agar tidak terjadi tumpang tindih guard
        $this->logoutAllGuards();

        // Deteksi otomatis: kalau formatnya email berarti Admin/Pengelola, selain itu NIS Murid
        $role = null;
        $user = null;
        $credentialsByRole = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? [
                'admin' => ['email' => $identifier, 'password' => $password],
                'pengelola' => ['email' => $identifier, 'password' => $password],
            ]
            : [
                'murid' => ['nis' => $identifier, 'password' => $password],
            ];

        foreach ($credentialsByRole as $candidateRole => $credentials) {
            if (Auth::guard($candidateRole)->attempt($credentials, $remember)) {
                $role = $candidateRole;
                $user = Auth::guard($candidateRole)->user();
                break;
            }
        }

        if (! $role || ! $user) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('identifier', 'remember'))
                ->withErrors(['identifier' => 'Email/NIS atau kata sandi tidak sesuai.']);
        }

        if ($role === 'pengelola' && $user instanceof PengelolaKantin && $user->status !== 'aktif') {
            Auth::guard('pengelola')->logout();

            return back()
                ->withInput($request->only('identifier'))
                ->withErrors(['identifier' => 'Akun pengelola Anda sedang nonaktif. Hubungi admin sekolah.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return redirect()->intended($this->dashboardRouteFor($role))
            ->with('success', 'Selamat datang kembali, '.$user->nama.'!');
    }

    // Tampilkan form pendaftaran murid.
    public function showRegister(): View|RedirectResponse
    {
        if ($redirect = $this->redirectIfAuthenticated()) {
            return $redirect;
        }

        return view('auth.register');
    }

    // Buat akun murid setelah datanya lolos validasi.
    public function register(RegisterMuridRequest $request): RedirectResponse
    {
        // Daftar mandiri khusus buat Murid, beres daftar langsung login otomatis
        $murid = Murid::create([
            'nis' => trim($request->string('nis')->toString()),
            'nama' => trim($request->string('nama')->toString()),
            'kelas' => trim($request->string('kelas')->toString()),
            'jenis_kelamin' => $request->string('jenis_kelamin')->toString(),
            'email' => $request->filled('email') ? trim($request->string('email')->toString()) : null,
            'no_telepon' => $request->filled('no_telepon') ? trim($request->string('no_telepon')->toString()) : null,
            'password' => $request->string('password')->toString(), // cast 'hashed' pada Model
        ]);

        $this->logoutAllGuards();
        Auth::guard('murid')->login($murid);
        $request->session()->regenerate();

        return redirect()->route('murid.katalog')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di KantinKita, '.$murid->nama.'.');
    }

    // Akhiri sesi login dari semua jenis akun.
    public function logout(Request $request): RedirectResponse
    {
        $this->logoutAllGuards();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah keluar dari sistem.');
    }

    // Arahkan pengguna yang sudah login ke halaman utamanya.
    protected function redirectIfAuthenticated(): ?RedirectResponse
    {
        foreach (['admin', 'pengelola', 'murid'] as $guard) {
            if (Auth::guard($guard)->check()) {
                return redirect()->to($this->dashboardRouteFor($guard));
            }
        }

        return null;
    }

    // Pilih alamat dashboard berdasarkan peran pengguna.
    protected function dashboardRouteFor(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'pengelola' => route('pengelola.dashboard'),
            default => route('murid.katalog'),
        };
    }

    // Keluarkan pengguna dari semua jenis akun yang mungkin sedang aktif.
    protected function logoutAllGuards(): void
    {
        foreach (['admin', 'pengelola', 'murid', 'web'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }
    }

    // Buat kunci pembatas percobaan login dari peran dan identitas akun.
    protected function throttleKey(string $role, string $identifier, Request $request): string
    {
        return Str::transliterate(Str::lower($role.'|'.$identifier).'|'.$request->ip());
    }
}

