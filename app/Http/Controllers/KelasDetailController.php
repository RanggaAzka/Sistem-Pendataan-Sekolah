<?php

namespace App\Http\Controllers;

use App\Models\kelasdetail;
use Illuminate\Http\Request;

class KelasDetailController extends Controller
{
    public function naikKelas(Request $request, $id)
    {
        $request->validate([
            'kelas_id' => 'required',
            'tahun_ajar_id' => 'required',
        ]);

        // set record lama menjadi tidak aktif
        kelasdetail::where('siswa_id', $id)
            ->where('status', 'aktif')
            ->update(['status' => 'nonaktif']);

        // buat record baru
        kelasdetail::create([
            'siswa_id' => $id,
            'kelas_id' => $request->kelas_id,
            'tahun_ajar_id' => $request->tahun_ajar_id,
            'status' => 'aktif'
        ]);

        return back()->with('success','Siswa naik kelas');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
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
