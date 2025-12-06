<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Edit Tahun Ajar') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
            <form action="{{ route('tahun-ajar.update', $data->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="font-semibold">Kode Tahun Ajar</label>
                    <input type="text" name="kode_tahun_ajara" value="{{ old('kode_tahun_ajara', $data->kode_tahun_ajara) }}"
                        class="w-full border rounded px-3 py-2">
                    @error('kode_tahun_ajara') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Nama Tahun Ajar</label>
                    <input type="text" name="nama_tahun_ajaran" value="{{ old('nama_tahun_ajaran', $data->nama_tahun_ajaran) }}"
                        class="w-full border rounded px-3 py-2">
                    @error('nama_tahun_ajaran') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('tahun-ajar.index') }}" class="mr-2 px-4 py-2 border rounded">Batal</a>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
