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
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    $resetUrl = null;

    $status = Password::sendResetLink(
        $request->only('email'),
        function ($user, $token) use (&$resetUrl) {

            // Membuat tautan reset password.
            $resetUrl = route('password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ]);

            // Mengirim notifikasi reset password.
            $user->sendPasswordResetNotification($token);
        }
    );

    if ($status === Password::RESET_LINK_SENT) {

        // Tampilkan tautan secara langsung hanya di lingkungan lokal.
        if (app()->environment('local')) {
            return back()
                ->with('status', __($status))
                ->with('reset_url', $resetUrl);
        }

        // Di hosting, tautan dikirim melalui email.
        return back()->with('status', __($status));
    }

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