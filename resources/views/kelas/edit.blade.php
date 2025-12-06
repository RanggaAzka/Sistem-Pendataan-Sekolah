<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Edit Kelas') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="font-semibold">Nama Kelas</label>
                    <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                           class="w-full border rounded px-3 py-2">
                    @error('nama_kelas') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
    <label class="font-semibold">Level Kelas</label>
    <input
        type="number"
        name="level_kelas"
        class="w-full border rounded px-3 py-2"
        value="{{ old('level_kelas', $kelas->level_kelas) }}"
        min="10"
        max="12"
        placeholder="Masukkan level kelas (10, 11, 12)"
    >
    @error('level_kelas')
        <p class="text-red-600 text-sm">{{ $message }}</p>
    @enderror
</div>


                <div class="mb-4">
                    <label class="font-semibold">Jurusan</label>
                    <select name="jurusan_id" class="w-full border rounded px-3 py-2">
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id }}" @selected(old('jurusan_id', $kelas->jurusan_id) == $j->id)>
                                {{ $j->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                    @error('jurusan_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('kelas.index') }}" class="mr-2 px-4 py-2 border rounded">Batal</a>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
