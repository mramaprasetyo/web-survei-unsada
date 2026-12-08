<?php

namespace App\Http\Controllers;

// Mengimpor Request untuk membaca input dari formulir.
use Illuminate\Http\Request;

// Mengimpor Password untuk menggunakan sistem reset password bawaan Laravel.
use Illuminate\Support\Facades\Password;

// Mengimpor Hash untuk mengenkripsi password baru.
use Illuminate\Support\Facades\Hash;

// Mengimpor Str untuk membuat remember token baru.
use Illuminate\Support\Str;

// Mengimpor event ketika password berhasil direset.
use Illuminate\Auth\Events\PasswordReset;

class PasswordResetController extends Controller
{
    // Menampilkan halaman formulir permintaan reset password.
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    // Memproses permintaan tautan reset password.
    public function sendResetLinkEmail(Request $request)
    {
        // Memastikan email diisi dan memiliki format email yang valid.
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Meminta Laravel membuat token dan mengirim notifikasi reset password.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Mengembalikan pesan jika tautan berhasil dibuat.
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        // Mengembalikan pesan error jika email tidak ditemukan atau pengiriman gagal.
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }

    // Menampilkan halaman untuk membuat password baru.
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // Memproses perubahan password pengguna.
    public function reset(Request $request)
    {
        // Memvalidasi token, email, password, dan konfirmasi password.
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Memeriksa token dan memperbarui password melalui password broker Laravel.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                // Mengenkripsi password baru sebelum disimpan.
                $user->password = Hash::make($password);

                // Mengganti remember token setelah password diperbarui.
                $user->setRememberToken(Str::random(60));

                // Menyimpan perubahan pada akun pengguna.
                $user->save();

                // Memberi tahu Laravel bahwa password pengguna berhasil direset.
                event(new PasswordReset($user));
            }
        );

        // Mengarahkan pengguna ke login jika reset berhasil.
        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Password berhasil diperbarui. Silakan login kembali.');
        }

        // Menampilkan pesan error jika token tidak valid atau sudah kedaluwarsa.
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}