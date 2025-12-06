<x-app-layout>

<div class="max-w-lg mx-auto bg-white p-6 rounded shadow ">
<form action="{{ route('jurusan.store') }}" method="POST">
    @csrf

    <div class="mb-4">
        <label class="font-semibold">Kode Jurusan</label>
        <input type="text" name="kode_jurusan"
               class="w-full border px-3 py-2 rounded"
               value="{{ old('kode_jurusan') }}">
        @error('kode_jurusan')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label class="font-semibold">Nama Jurusan</label>
        <input type="text" name="nama_jurusan"
               class="w-full border px-3 py-2 rounded"
               value="{{ old('nama_jurusan') }}">
        @error('nama_jurusan')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
</form>
</div>
</x-layout-app>
