<x-app-layout>

<form action="{{ route('kelas.store') }}" method="POST"
      class="bg-white p-6 rounded shadow w-full max-w-xl justify-center mx-auto mt-10">
    @csrf

    <div class="mb-4">
        <label class="font-semibold">Nama Kelas</label>
        <input type="text" name="nama_kelas"
               class="w-full border px-3 py-2 rounded"
               value="{{ old('nama_kelas') }}">
        @error('nama_kelas')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

 <div class="mb-4">
    <label class="font-semibold">Level Kelas</label>
    <input type="number" 
           name="level_kelas" 
           class="w-full border px-3 py-2 rounded"
           min="10" max="12"
           placeholder="Masukkan level kelas (10, 11, 12)">
    
    @error('level_kelas')
        <p class="text-red-600 text-sm">{{ $message }}</p>
    @enderror
</div>


    <div class="mb-4">
        <label class="font-semibold">Jurusan</label>
        <select name="jurusan_id" class="w-full border px-3 py-2 rounded">
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
            @endforeach
        </select>
        @error('jurusan_id')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

   

    <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
</form>

</x-layout-app>
