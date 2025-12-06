<?php

namespace App\Http\Controllers;

use App\Models\jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $data = jurusan::paginate(10);
        return view('jurusan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_jurusan' => 'required|unique:jurusans',
            'nama_jurusan' => 'required',
        ]);

        jurusan::create($request->all());
        return redirect()->route('jurusan.index')->with('success','Berhasil tambah');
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
         $data = jurusan::findOrFail($id);
        return view('jurusan.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $data = jurusan::findOrFail($id);

    $request->validate([
        'kode_jurusan' => [
            'required',
            Rule::unique('jurusans', 'kode_jurusan')->ignore($data->id)
        ],
        'nama_jurusan' => 'required'
    ]);

    // cek mass assignment (pastikan $fillable di model)
    $data->update($request->only(['kode_jurusan', 'nama_jurusan']));

    return redirect()->route('jurusan.index')->with('success', 'Data berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = jurusan::findOrFail($id);
        $data->delete();
        return redirect()->route('jurusan.index');

    }
}
