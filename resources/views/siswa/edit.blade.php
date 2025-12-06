<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Edit Siswa') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
            <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="font-semibold">NISN</label>
                    <input type="text" name="nisn" value="{{ old('nisn', $siswa->nisn) }}"
                           class="w-full border rounded px-3 py-2">
                    @error('nisn') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}"
                           class="w-full border rounded px-3 py-2">
                    @error('nama_lengkap') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Alamat</label>
                    <textarea name="alamat" class="w-full border rounded px-3 py-2">{{ old('alamat', $siswa->alamat) }}</textarea>
                    @error('alamat') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="font-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}"
                               class="w-full border rounded px-3 py-2">
                        @error('tanggal_lahir') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="font-semibold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full border rounded px-3 py-2">
                            <option value="laki-laki" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) == 'L')>Laki-Laki</option>
                            <option value="Perempuan" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) == 'P')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="font-semibold">Tahun Ajar (kelas aktif)</label>
                        <select name="tahun_ajar_id" class="w-full border rounded ">
                            @foreach($tahunAjar as $t)
                                <option value="{{ $t->id }}" @selected(old('tahun_ajar_id', $siswa->tahun_ajar_id) == $t->id)>{{ $t->nama_tahun_ajaran }}</option>
                            @endforeach
                        </select>
                        @error('tahun_ajar_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="font-semibold">Jurusan</label>
                        <select name="jurusan_id" class="w-full border rounded px-3 py-2">
                            @foreach($jurusan as $j)
                                <option value="{{ $j->id }}" @selected(old('jurusan_id', $siswa->jurusan_id) == $j->id)>{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                        @error('jurusan_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="font-semibold">Kelas</label>
                        <select name="kelas_id" class="w-full border rounded px-3 py-2">
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $k->id)>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                        @error('kelas_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('siswa.index') }}" class="mr-2 px-4 py-2 border rounded">Batal</a>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
