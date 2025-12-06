<?php

namespace App\Http\Controllers;

use App\Models\jurusan;
use App\Models\kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
     $search = $request->search; // <-- tambahkan ini dulu

    $siswa = Siswa::with('kelas', 'jurusan')
        ->when($search, function($q) use ($search) {
            $q->where(function($query) use ($search) {
                $query->where('nama_lengkap', 'like', "%$search%")
                      ->orWhere('nisn', 'like', "%$search%");
            });
        })
        ->latest()
        ->take(10)
        ->get();

    return view('dashboard', [
        'totalSiswa' => Siswa::count(),
        'totalJurusan' => Jurusan::count(),
        'totalKelas' => Kelas::count(),
        'totalUser' => User::count(),
        'siswa' => $siswa
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
