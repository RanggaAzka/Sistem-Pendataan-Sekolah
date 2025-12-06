<?php

namespace App\Http\Controllers;

use App\Models\jurusan;
use App\Models\kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Kelas::with('jurusan')->paginate(10);
        return view('kelas.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('kelas.create', [
            'jurusan' => jurusan::all(),

        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'nama_kelas'   => 'required',
            'level_kelas'  => 'required',
            'jurusan_id'   => 'required',
        ]);

        kelas::create($request->all());
        return redirect()->route('kelas.index')->with('success','Berhasil tambah');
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
        $data = kelas::findOrFail($id);

        return view('kelas.edit', [
        'kelas' => $data,
        'jurusan' => Jurusan::all(),
    ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $data = kelas::findOrFail($id);

    // validasi
    $request->validate([
        'nama_kelas' => 'required',
         'level_kelas' => 'required|integer|min:10|max:12',
    ]);

    // update data
    $data->update($request->only(['nama_kelas', 'level_kelas']));

    // redirect
    return redirect()
        ->route('kelas.index')
        ->with('success', 'Data kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = kelas::findOrFail($id);
        $data->delete();
        return redirect()->route('kelas.index');
    }
}
