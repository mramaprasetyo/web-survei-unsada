<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Unit;
use Illuminate\Http\Request;

class ManajemenAdminController extends Controller
{
    /**
     * Memastikan hanya Admin utama yang dapat mengakses halaman.
     */
    private function pastikanAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        return null;
    }

    /**
     * Menampilkan halaman Manajemen Admin dan Manajemen Unit.
     */
    public function index(Request $request)
    {
        if ($redirect = $this->pastikanAdmin()) {
            return $redirect;
        }

        // Daftar akun Admin dan Admin Unit.
        $queryAdmin = User::whereIn('role', ['admin', 'admin_unit'])
            ->with('unit')
            ->latest();

        if ($request->filled('search')) {
            $keyword = trim($request->search);

            $queryAdmin->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if (
            $request->filled('jenis') &&
            in_array($request->jenis, ['admin', 'admin_unit'])
        ) {
            $queryAdmin->where('role', $request->jenis);
        }

        if ($request->filled('unit_id')) {
            $queryAdmin->where('unit_id', $request->unit_id);
        }

        $daftarAdmin = $queryAdmin->paginate(10)
            ->withQueryString();

        // Daftar unit untuk tabel.
        $daftarUnit = Unit::withCount('admins')
            ->withCount('surveys')
            ->orderBy('name')
            ->paginate(10, ['*'], 'halaman_unit')
            ->withQueryString();

        // Semua unit untuk pilihan filter akun Admin.
        $semuaUnit = Unit::orderBy('name')->get();

        // Statistik akun.
        $totalAdmin = User::where('role', 'admin')->count();
        $totalAdminUnit = User::where('role', 'admin_unit')->count();
        $totalUnit = Unit::count();

        return view('admin.manajemen-admin', compact(
            'daftarAdmin',
            'daftarUnit',
            'semuaUnit',
            'totalAdmin',
            'totalAdminUnit',
            'totalUnit'
        ));
    }
    
/**
 * Menampilkan formulir tambah Admin Unit.
 */
public function create()
{
    if ($redirect = $this->pastikanAdmin()) {
        return $redirect;
    }

    // Hanya tampilkan unit yang belum memiliki Admin Unit.
    $unitTersedia = Unit::whereDoesntHave('admins')
        ->orderBy('name')
        ->get();

    return view('admin.tambah-admin', compact('unitTersedia'));
}

/**
 * Menyimpan akun Admin Unit baru.
 */
public function store(Request $request)
{
    if ($redirect = $this->pastikanAdmin()) {
        return $redirect;
    }

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
        'unit_id' => 'required|exists:units,id|unique:users,unit_id',
    ], [
        'name.required' => 'Nama admin wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan akun lain.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
        'unit_id.required' => 'Silakan pilih unit.',
        'unit_id.exists' => 'Unit yang dipilih tidak ditemukan.',
        'unit_id.unique' => 'Unit tersebut sudah memiliki Admin Unit.',
    ]);

    $adminUnit = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => $validated['password'],
        'role' => 'admin_unit',
        'unit_id' => $validated['unit_id'],
        'must_change_password' => true,
    ]);

    return redirect()
        ->route('admin.manajemen-admin.detail', $adminUnit->id)
        ->with('success', 'Akun Admin Unit berhasil dibuat.')
        ->with('temporary_password', $validated['password']);
}

    
/**
 * Menampilkan detail akun Admin Unit.
 */
public function show(User $adminUnit)
{
    if ($redirect = $this->pastikanAdmin()) {
        return $redirect;
    }

    // Pastikan akun yang dibuka benar-benar Admin Unit.
    abort_unless($adminUnit->role === 'admin_unit', 404);

    $adminUnit->load('unit');

    return view('admin.detail-admin-unit', compact('adminUnit'));
}


/**
 * Menampilkan formulir edit Admin Unit.
 */
public function edit(User $adminUnit)
{
    if ($redirect = $this->pastikanAdmin()) {
        return $redirect;
    }

    abort_unless($adminUnit->role === 'admin_unit', 404);

    $adminUnit->load('unit');

    return view('admin.edit-admin-unit', compact('adminUnit'));
}

/**
 * Memperbarui nama dan email Admin Unit.
 */
public function update(Request $request, User $adminUnit)
{
    if ($redirect = $this->pastikanAdmin()) {
        return $redirect;
    }

    abort_unless($adminUnit->role === 'admin_unit', 404);

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            'unique:users,email,' . $adminUnit->id,
        ],
    ], [
        'name.required' => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan akun lain.',
    ]);

    $adminUnit->update($validated);

    return redirect()
        ->route('admin.manajemen-admin')
        ->with('success', 'Data Admin Unit berhasil diperbarui.');
}

/**
 * Menghapus akun Admin Unit.
 */
public function destroy(User $adminUnit)
{
    if ($redirect = $this->pastikanAdmin()) {
        return $redirect;
    }

    abort_unless($adminUnit->role === 'admin_unit', 404);

    // Lindungi data survei dan respons yang sudah dimiliki.
    if ($adminUnit->surveys()->exists() || $adminUnit->responses()->exists()) {
        return redirect()->route('admin.manajemen-admin')
            ->with('error', 'Akun tidak dapat dihapus karena masih memiliki data survei atau respons. Silakan nonaktifkan akun tersebut.');
    }

    $adminUnit->delete();

    return redirect()->route('admin.manajemen-admin')
        ->with('success', 'Akun Admin Unit berhasil dihapus.');
}



/**
 * Mengatur ulang password akun Admin Unit.
 */
public function resetPassword(Request $request, User $adminUnit)
{
    if ($redirect = $this->pastikanAdmin()) {
        return $redirect;
    }

    abort_unless($adminUnit->role === 'admin_unit', 404);

    $validated = $request->validate([
        'current_password' => ['required', 'current_password'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ], [
        'current_password.required' => 'Masukkan password Admin Utama untuk konfirmasi.',
        'current_password.current_password' => 'Password Admin Utama yang dimasukkan salah.',
        'password.required' => 'Password baru wajib diisi.',
        'password.min' => 'Password baru minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
    ]);

    // Simpan password baru dan wajibkan Admin Unit menggantinya.
    $adminUnit->password = $validated['password'];
    $adminUnit->must_change_password = true;
    $adminUnit->save();

    return redirect()
        ->route('admin.manajemen-admin.detail', $adminUnit->id)
        ->with('success', 'Password Admin Unit berhasil direset.')
        ->with('temporary_password', $validated['password']);
}


/**
 * Mengubah status aktif/nonaktif akun Admin Unit.
 */
public function toggleStatus(User $adminUnit)
{
    if ($redirect = $this->pastikanAdmin()) {
        return $redirect;
    }

    abort_unless($adminUnit->role === 'admin_unit', 404);

    $adminUnit->is_active = !$adminUnit->is_active;
    $adminUnit->save();

    $pesan = $adminUnit->is_active
        ? 'Akun Admin Unit berhasil diaktifkan.'
        : 'Akun Admin Unit berhasil dinonaktifkan.';

    return redirect()
        ->route('admin.manajemen-admin')
        ->with('success', $pesan);
}


    /**
     * Menyimpan unit baru.
     */
    public function storeUnit(Request $request)
    {
        if ($redirect = $this->pastikanAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:units,name',
        ], [
            'name.required' => 'Nama unit wajib diisi.',
            'name.max' => 'Nama unit maksimal 100 karakter.',
            'name.unique' => 'Nama unit tersebut sudah terdaftar.',
        ]);

        Unit::create($validated);

        return redirect()
            ->route('admin.manajemen-admin', ['tab' => 'unit'])
            ->with('success', 'Unit berhasil ditambahkan.');
    }

    /**
     * Mengubah nama unit.
     */
    public function updateUnit(Request $request, Unit $unit)
    {
        if ($redirect = $this->pastikanAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:units,name,' . $unit->id,
        ], [
            'name.required' => 'Nama unit wajib diisi.',
            'name.max' => 'Nama unit maksimal 100 karakter.',
            'name.unique' => 'Nama unit tersebut sudah digunakan unit lain.',
        ]);

        $unit->update($validated);

        return redirect()
            ->route('admin.manajemen-admin', ['tab' => 'unit'])
            ->with('success', 'Nama unit berhasil diperbarui.');
    }

    /**
     * Menghapus unit yang belum digunakan.
     */
    public function destroyUnit(Unit $unit)
    {
        if ($redirect = $this->pastikanAdmin()) {
            return $redirect;
        }

        if (
            $unit->admins()->exists() ||
            $unit->surveys()->exists()
        ) {
            return redirect()
                ->route('admin.manajemen-admin', ['tab' => 'unit'])
                ->with('error', 'Unit tidak dapat dihapus karena sudah digunakan oleh akun Admin Unit atau survei.');
        }

        $unit->delete();

        return redirect()
            ->route('admin.manajemen-admin', ['tab' => 'unit'])
            ->with('success', 'Unit berhasil dihapus.');
    }
}
