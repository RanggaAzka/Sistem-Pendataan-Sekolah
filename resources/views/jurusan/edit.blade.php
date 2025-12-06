<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Edit Jurusan') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
            <form action="{{ route('jurusan.update', $data->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="font-semibold">Kode Jurusan</label>
                    <input type="text" name="kode_jurusan" value="{{ old('kode_jurusan', $data->kode_jurusan) }}"
                        class="w-full border rounded px-3 py-2">
                    @error('kode_jurusan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Nama Jurusan</label>
                    <input type="text" name="nama_jurusan" value="{{ old('nama_jurusan', $data->nama_jurusan) }}"
                        class="w-full border rounded px-3 py-2">
                    @error('nama_jurusan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('jurusan.index') }}" class="mr-2 px-4 py-2 border rounded">Batal</a>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
