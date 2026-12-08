<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DataRespondenController extends Controller
{
    private function pastikanAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->pastikanAdmin()) {
            return $redirect;
        }

        $kategori = [
            'mahasiswa' => 'Mahasiswa',
            'dosen' => 'Dosen',
            'karyawan' => 'Karyawan',
            'alumni' => 'Alumni',
            'lainnya' => 'Lainnya',
        ];

        $totalResponden = User::where('role', 'responden')->count();

        $jumlahKategori = User::where('role', 'responden')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $query = User::where('role', 'responden')
            ->withCount('responses');

        if ($request->filled('search')) {
            $keyword = trim($request->search);

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if (array_key_exists($request->kategori, $kategori)) {
            $query->where('status', $request->kategori);
        }

        $responden = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.data-responden', compact(
            'kategori',
            'totalResponden',
            'jumlahKategori',
            'responden'
        ));
    }

    public function show($id)
    {
        if ($redirect = $this->pastikanAdmin()) {
            return $redirect;
        }

        $responden = User::where('role', 'responden')
            ->withCount('responses')
            ->findOrFail($id);

        return view('admin.detail-responden', compact('responden'));
    }
}
