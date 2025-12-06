<?php

namespace App\Http\Controllers;

use App\Models\tahun_ajar;
use Illuminate\Http\Request;

class TahunAjarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = tahun_ajar::paginate(10);
        return view('tahunajar.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('tahunajar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'kode_tahun_ajara' => 'required|unique:tahun_ajars',
            'nama_tahun_ajaran' => 'required',
        ]);

        tahun_ajar::create($request->all());
        return redirect()->route('tahun-ajar.index')->with('success','Data ditambahkan');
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
        $data = tahun_ajar::findOrFail($id);
    return view('tahunajar.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tahun_ajar = tahun_ajar::findOrFail($id);

    $request->validate([
        'kode_tahun_ajara' => 'required|unique:tahun_ajars,kode_tahun_ajara,' . $id,
        'nama_tahun_ajaran' => 'required',
    ]);

    $tahun_ajar->update($request->all());

    return redirect()->route('tahun-ajar.index')->with('success', 'Data diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = tahun_ajar::findOrFail($id);
        $data->delete();
        return redirect()->route('tahun-ajar.index');
    }
}
