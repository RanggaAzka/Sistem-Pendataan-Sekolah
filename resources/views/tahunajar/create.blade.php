<x-app-layout>

<form action="{{ route('tahun-ajar.store') }}" method="POST" class="bg-white p-6 rounded shadow w-full max-w-lg justify-center mx-auto mt-10">
    @csrf

    <div class="mb-4">
        <label>Kode Tahun Ajar</label>
        <input type="text" name="kode_tahun_ajara" class="w-full px-3 py-2 border rounded"
               value="{{ old('kode_tahun_ajara') }}">

        @error('kode_tahun_ajara')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label>Nama Tahun Ajar</label>
        <input type="text" name="nama_tahun_ajaran" class="w-full px-3 py-2 border rounded"
               value="{{ old('nama_tahun_ajaran') }}">

        @error('nama_tahun_ajaran')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
</form>

</x-app-layout>
