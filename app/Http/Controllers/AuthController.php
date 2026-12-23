<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'status' => [
            'required',
            'in:mahasiswa,dosen,karyawan,alumni,lainnya'
        ],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'status' => $validated['status'],
        'password' => $validated['password'],
        'role' => 'responden',
    ]);

    Auth::login($user);

    $request->session()->regenerate();
    

    return redirect()->route('dashboard');
}

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if (!Auth::attempt(
        $credentials,
        $request->boolean('remember')
    )) {
        throw ValidationException::withMessages([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ]);
    }

    $request->session()->regenerate();

    $user = Auth::user();

    // Cek apakah akun Admin Unit sedang nonaktif.
    if ($user->role === 'admin_unit' && !$user->is_active) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        throw ValidationException::withMessages([
            'email' => 'Akun Admin Unit sedang dinonaktifkan. Silakan hubungi Admin Utama.',
        ]);
    }

    // Admin Unit wajib mengganti password sementara.
    if (
        $user->role === 'admin_unit' &&
        $user->must_change_password
    ) {
        return redirect()->route('admin-unit.password.change');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'admin_unit') {
        return redirect()->route('admin-unit.dashboard');
    }

    return redirect()->route('dashboard');
}

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    
public function dashboard()
{
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'admin_unit') {
        return redirect()->route('admin-unit.dashboard');
    }

    $now = now();

    // Mengambil survei aktif yang sesuai kategori responden.
    $availableSurveys = \App\Models\Survey::with(['admin', 'targets'])
        ->where('status', 'active')
        ->whereHas('targets', function ($query) use ($user) {
            $query->where('category', $user->status);
        })
        ->where(function ($query) use ($now) {
            $query->whereNull('start_date')
                ->orWhere('start_date', '<=', $now);
        })
        ->where(function ($query) use ($now) {
            $query->where('no_deadline', true)
                ->orWhereNull('end_date')
                ->orWhere('end_date', '>=', $now);
        })
        ->whereDoesntHave('responses', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->where('is_anonymous', false);
        })
        ->latest()
        ->get();

    // Menghitung survei yang sudah diselesaikan akun ini.
    $completedSurveys = \App\Models\Response::where('user_id', $user->id)
        ->where('is_anonymous', false)
        ->whereNotNull('submitted_at')
        ->count();

    $totalAvailable = $availableSurveys->count();

    return view('dashboard', compact(
        'user',
        'availableSurveys',
        'completedSurveys',
        'totalAvailable'
    ));
}

    
public function adminDashboard()
{
    if (Auth::user()->role !== 'admin') {
        return redirect()->route('dashboard');
    }

    $totalSurveys = \App\Models\Survey::count();
    $totalResponses = \App\Models\Response::count();
    $totalAnswers = \App\Models\Answer::count();

    return view('admin.dashboard-admin', compact(
        'totalSurveys',
        'totalResponses',
        'totalAnswers'
    ));
}

// TAMBAHKAN METHOD BARU DI BAWAH INI
public function adminUnitDashboard()
{
    $user = Auth::user();

    if (!$user || $user->role !== 'admin_unit') {
        abort(403, 'Kamu tidak memiliki akses ke halaman Admin Unit.');
    }

    if (!$user->unit_id || !$user->unit) {
        abort(403, 'Akun Admin Unit belum terhubung dengan unit.');
    }

    $unitId = $user->unit_id;

    $totalSurveys = \App\Models\Survey::where('unit_id', $unitId)
        ->count();

    $totalResponses = \App\Models\Response::whereHas(
        'survey',
        function ($query) use ($unitId) {
            $query->where('unit_id', $unitId);
        }
    )->count();

    $totalAnswers = \App\Models\Answer::whereHas(
        'response.survey',
        function ($query) use ($unitId) {
            $query->where('unit_id', $unitId);
        }
    )->count();

    $unit = $user->unit;

    return view('admin.dashboard-admin', compact(
        'totalSurveys',
        'totalResponses',
        'totalAnswers',
        'unit'
    ));
}


public function showAdminUnitChangePassword()
{
    $user = Auth::user();

    abort_unless($user && $user->role === 'admin_unit', 403);

    return view('auth.admin-unit-change-password');
}

public function updateAdminUnitPassword(Request $request)
{
    $user = Auth::user();

    abort_unless($user && $user->role === 'admin_unit', 403);

    $validated = $request->validate([
        'current_password' => ['required', 'current_password'],
        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed',
            'different:current_password',
        ],
    ], [
        'current_password.required' => 'Masukkan password sementara saat ini.',
        'current_password.current_password' => 'Password sementara yang dimasukkan salah.',
        'password.required' => 'Password baru wajib diisi.',
        'password.min' => 'Password baru minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        'password.different' => 'Password baru harus berbeda dari password sementara.',
    ]);

    // Password otomatis di-hash oleh cast pada model User.
    $user->password = $validated['password'];
    $user->must_change_password = false;
    $user->save();

    $request->session()->regenerate();

    return redirect()
        ->route('admin-unit.dashboard')
        ->with('success', 'Password berhasil diganti. Selamat datang.');
}
}