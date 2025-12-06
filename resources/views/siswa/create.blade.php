<x-app-layout>

<form action="{{ route('siswa.store') }}" method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow w-full max-w-3xl space-y-4 justify-center mx-auto mt-10">
    @csrf

    <div>
        <label class="font-semibold">NISN</label>
        <input type="text" name="nisn" class="w-full border rounded px-3 py-2"
               value="{{ old('nisn') }}">
        @error('nisn')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="font-semibold">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="w-full border rounded px-3 py-2"
               value="{{ old('nama_lengkap') }}">
        @error('nama_lengkap')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="font-semibold">Alamat</label>
        <textarea name="alamat" class="w-full border rounded px-3 py-2">{{ old('alamat') }}</textarea>
        @error('alamat')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="font-semibold">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir"
               class="w-full border rounded px-3 py-2"
               value="{{ old('tanggal_lahir') }}">
        @error('tanggal_lahir')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="font-semibold">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="w-full border rounded px-3 py-2">
            <option value="laki-laki">Laki-Laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
        @error('jenis_kelamin')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="font-semibold">Jurusan</label>
        <select name="jurusan_id" class="w-full border rounded px-3 py-2">
            @foreach ($jurusan as $j)
                <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
            @endforeach
        </select>
        @error('jurusan_id')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="font-semibold">Kelas</label>
        <select name="kelas_id" class="w-full border rounded px-3 py-2">
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
        @error('kelas_id')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="font-semibold">Tahun Ajar</label>
        <select name="tahun_ajar_id" class="w-full border rounded px-3 py-2">
            @foreach ($tahunAjar as $t)
                <option value="{{ $t->id }}">{{ $t->nama_tahun_ajaran }}</option>
            @endforeach
        </select>
        @error('tahun_ajar_id')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
</form>

</x-app-layout>
