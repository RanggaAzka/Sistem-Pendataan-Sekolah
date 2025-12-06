<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Kelasdetail;
use App\Models\Siswa;
use App\Models\Tahun_ajar;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function storeRiwayat(Request $request, $id)
{
    $request->validate([
        'kelas_id' => 'required|exists:kelas,id',
        'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
    ]);

    // Nonaktifkan semua riwayat lama
    Kelasdetail::where('siswa_id', $id)->update([
        'status' => 'nonaktif'
    ]);

    // Tambahkan riwayat baru
    Kelasdetail::create([
        'siswa_id' => $id,
        'kelas_id' => $request->kelas_id,
        'tahun_ajar_id' => $request->tahun_ajar_id,
        'status' => 'aktif'
    ]);

    // Update info siswa agar data bagian atas ikut berubah
    Siswa::where('id', $id)->update([
        'kelas_id' => $request->kelas_id,
        'tahun_ajar_id' => $request->tahun_ajar_id
    ]);

    return back()->with('success', 'Siswa berhasil naik kelas.');
}


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $data = Siswa::with(['kelas', 'jurusan'])
        ->when($request->search, function ($query) use ($request) {
            $query->where('nama_lengkap', 'like', '%'.$request->search.'%')
                  ->orWhere('nisn', 'like', '%'.$request->search.'%');
        })
        ->when($request->kelas, function ($query) use ($request) {
            $query->where('kelas_id', $request->kelas);
        })
        ->when($request->jurusan, function ($query) use ($request) {
            $query->where('jurusan_id', $request->jurusan);
        })
        ->paginate(10);
    $jurusan = Jurusan::all();
    $kelas = Kelas::all();

    return view('siswa.index', compact('data', 'jurusan', 'kelas'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswa.create', [
            'jurusan' => Jurusan::all(),
            'kelas' => Kelas::all(),
            'tahunAjar' => Tahun_ajar::all(),
        ]);
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
        'nisn' => 'required|numeric|unique:siswas,nisn',
        'nama_lengkap' => 'required|string',
        'jenis_kelamin' => 'required|in:laki-laki,Perempuan',
        'tanggal_lahir' => 'required|date',
        'alamat' => 'required|string',
        'kelas_id' => 'required|exists:kelas,id',
        'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
    ]);

    // Buat siswa
    $siswa = Siswa::create([
        'nisn' => $data['nisn'],
        'nama_lengkap' => $data['nama_lengkap'],
        'jenis_kelamin' => $data['jenis_kelamin'],
        'tanggal_lahir' => $data['tanggal_lahir'],
        'alamat' => $data['alamat'],
        'jurusan_id' => Kelas::find($data['kelas_id'])->jurusan_id,
        'kelas_id' => $data['kelas_id'],
        'tahun_ajar_id' => $data['tahun_ajar_id'],
    ]);

    // 🔥 Tambahkan riwayat kelas pertama
    Kelasdetail::create([
        'siswa_id' => $siswa->id,
        'kelas_id' => $data['kelas_id'],
        'tahun_ajar_id' => $data['tahun_ajar_id'],
        'status' => 'aktif'
    ]);

    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambah.');
    
    }

    public function show(string $id)
    {
       $siswa = Siswa::with([
        'jurusan',
        
    ])->findOrFail($id);

    $kelas = Kelas::all();
    $tahunAjar = Tahun_ajar::all();

    return view('siswa.show', compact('siswa', 'kelas', 'tahunAjar'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('siswa.edit', [
            'siswa'      => $siswa,
            'jurusan'    => Jurusan::all(),
            'kelas'      => Kelas::all(),
            'tahunAjar'  => Tahun_ajar::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $data = $request->validate([
            'nisn'           => 'required|numeric|unique:siswas,nisn,' . $siswa->id,
            'nama_lengkap'   => 'required',
            'tanggal_lahir'  => 'required|date',
            'alamat'         => 'required',
            'jenis_kelamin'  => 'required',
            'kelas_id'       => 'required|exists:kelas,id',
            'tahun_ajar_id'  => 'required|exists:tahun_ajars,id',
        ]);

        $kelas = Kelas::with('jurusan')->findOrFail($data['kelas_id']);

        $siswa->update([
            'nisn'           => $data['nisn'],
            'nama_lengkap'   => $data['nama_lengkap'],
            'jenis_kelamin'  => $data['jenis_kelamin'],
            'tanggal_lahir'  => $data['tanggal_lahir'],
            'alamat'         => $data['alamat'],
            'jurusan_id'     => $kelas->jurusan->id,
            'kelas_id'       => $kelas->id,
            'tahun_ajar_id'  => $data['tahun_ajar_id'],
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('siswa.index');
    }
}
