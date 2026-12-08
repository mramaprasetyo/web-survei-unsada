<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PengaturanSistemController extends Controller
{
    private function pastikanAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Kamu tidak memiliki akses ke Pengaturan Sistem.');
        }
    }

    public function index()
    {
        $this->pastikanAdmin();

        $admin = auth()->user();

        return view('admin.pengaturan-sistem', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $this->pastikanAdmin();

        $admin = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $admin->id,
        ]);

        $admin->update($validated);

        return redirect()
            ->route('admin.pengaturan-sistem')
            ->with('success', 'Profil Admin berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'current_password' => 'required',
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8),
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ]);

        $admin = auth()->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Password lama yang dimasukkan salah.',
                ])
                ->withInput();
        }

        $admin->password = $request->password;
        $admin->save();

        return redirect()
            ->route('admin.pengaturan-sistem')
            ->with('success', 'Password berhasil diperbarui.');
    }
}