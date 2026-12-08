<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Mengarahkan pengguna ke halaman login Google.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Menerima data akun dari Google.
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $googleId = $googleUser->getId();
            $email = $googleUser->getEmail();
            $name = $googleUser->getName();

            // Pastikan data akun Google tersedia dan email terverifikasi.
            $emailVerified = $googleUser->user['email_verified'] ?? false;

            if (!$googleId || !$email || !$emailVerified) {
                return redirect()
                    ->route('login')
                    ->with('error', 'Akun Google tidak memiliki email terverifikasi.');
            }

            // Periksa berdasarkan Google ID terlebih dahulu.
            $user = User::where('google_id', $googleId)->first();

            // Jika belum ditemukan, periksa berdasarkan email.
            if (!$user) {
                $user = User::where('email', $email)->first();
            }

            // Jika email sudah terdaftar.
            if ($user) {

                // Admin hanya boleh login dengan email dan password.
                if ($user->role !== 'responden') {
                    return redirect()
                        ->route('login')
                        ->with('error', 'Akun admin harus menggunakan login email dan password.');
                }

                // Jangan mengambil alih hubungan Google ID milik akun lain.
                if ($user->google_id && $user->google_id !== $googleId) {
                    return redirect()
                        ->route('login')
                        ->with('error', 'Email ini sudah terhubung dengan akun Google lain.');
                }

                // Hubungkan akun Google jika belum pernah ditautkan.
                if (!$user->google_id) {
                    $user->google_id = $googleId;
                    $user->save();
                }

                Auth::login($user);
                request()->session()->regenerate();

                return redirect()->route('dashboard');
            }

            // Pengguna baru: simpan data sementara di session.
            session([
                'google_registration' => [
                    'google_id' => $googleId,
                    'email' => $email,
                    'name' => $name ?: 'Pengguna Google',
                ],
            ]);

            return redirect()->route('google.register');

        } catch (Throwable $e) {

            report($e);

            return redirect()
                ->route('login')
                ->with('error', 'Login Google gagal. Silakan coba kembali.');
        }
    }

        /**
     * Mengarahkan responden Google untuk konfirmasi penghapusan akun.
     */
    public function redirectForDelete()
    {
        $user = Auth::user();

        if (!$user || !$user->google_id) {
            return redirect()
                ->route('responden.profil.edit')
                ->with('error', 'Akun ini tidak terhubung dengan Google.');
        }

        return Socialite::driver('google')
            ->redirectUrl(route('google.delete.callback'))
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**
     * Memverifikasi akun Google dan menghapus akun responden.
     */
    public function deleteCallback(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
        return redirect()
        ->route('login')
        ->with('error', 'DEBUG: Sesi login tidak terbaca pada callback Google.');
}

        if (!$user || !$user->google_id || $user->role !== 'responden') {
            return redirect()->route('login')
                ->with('error', 'Sesi akun tidak valid.');
        }

        try {
            $googleUser = Socialite::driver('google')
                ->redirectUrl(route('google.delete.callback'))
                ->user();

            // Pastikan Google ID yang dikonfirmasi sama dengan akun yang login.
            if ((string) $user->google_id !== (string) $googleUser->getId()) {
                return redirect()
                    ->route('responden.profil.edit')
                    ->with('error', 'Akun Google yang dipilih tidak sesuai dengan akun UNSADA ini.');
            }

            DB::transaction(function () use ($user) {
                // Pertahankan jawaban survei, tetapi lepaskan hubungan akun.
                $user->responses()->update([
                    'user_id' => null,
                ]);

                // Hapus akun responden.
                $user->delete();
            });

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('success', 'Akun berhasil dihapus. Jawaban survei yang telah dikirim tetap tersimpan.');

        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('responden.profil.edit')
                ->with('error', 'Konfirmasi Google gagal. Akun tidak dihapus. Silakan coba kembali.');
        }
    }

    /**
     * Menampilkan form pemilihan status responden baru.
     */
    public function showRegister()
    {
        if (!session()->has('google_registration')) {
            return redirect()->route('login');
        }

        return view('auth.google-register');
    }

    /**
     * Membuat akun responden baru dari akun Google.
     */
    public function register(Request $request)
    {
        $googleData = session('google_registration');

        if (!$googleData) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'status' => [
                'required',
                'in:mahasiswa,dosen,karyawan,alumni,lainnya',
            ],
        ]);

        // Pastikan email belum digunakan akun lain.
        if (User::where('email', $googleData['email'])->exists()) {
            session()->forget('google_registration');

            return redirect()
                ->route('login')
                ->with('error', 'Email sudah terdaftar. Silakan login.');
        }

        $user = User::create([
            'name' => $googleData['name'],
            'email' => $googleData['email'],
            'google_id' => $googleData['google_id'],
            'status' => $validated['status'],
            'password' => Hash::make(Str::random(64)),
            'role' => 'responden',
        ]);

        session()->forget('google_registration');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Pendaftaran melalui Google berhasil.');
    }
}
