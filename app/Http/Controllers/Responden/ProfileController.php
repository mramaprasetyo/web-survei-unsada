<?php

namespace App\Http\Controllers\Responden;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil responden.
     */
    public function edit()
    {
        $user = Auth::user();

        if ($user->role !== 'responden') {
            return redirect()->route('admin.dashboard');
        }

        return view('responden.profil.edit', compact('user'));
    }

    /**
     * Memperbarui nama dan email responden.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'responden') {
            return redirect()->route('admin.dashboard');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update($validated);

        return redirect()
            ->route('responden.profil.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    
/**
 * Menghapus akun responden.
 */
public function destroy(Request $request)
{
    $user = Auth::user();

    if ($user->role !== 'responden') {
        return redirect()->route('admin.dashboard');
    }

    // Akun Google harus dikonfirmasi melalui Google.
    if ($user->google_id) {
        return redirect()
            ->route('responden.profil.edit')
            ->with('error', 'Silakan gunakan tombol Konfirmasi dengan Google untuk menghapus akun.');
    }

    // Akun biasa wajib memasukkan password UNSADA.
    $request->validate([
        'password' => ['required', 'current_password'],
    ]);

    DB::transaction(function () use ($user) {
        // Pertahankan jawaban survei, lepaskan hubungan dengan akun.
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
        ->with('success', 'Akun berhasil dihapus. Jawaban survei tetap tersimpan.');
}

}
