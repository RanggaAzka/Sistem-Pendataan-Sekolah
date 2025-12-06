<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Siswa
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow">

            {{-- ============================= --}}
            {{-- INFORMASI + FORM BERSEBELAHAN --}}
            {{-- ============================= --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- ===================== --}}
                {{-- INFORMASI SISWA (KIRI) --}}
                {{-- ===================== --}}
                <div class="md:col-span-2 p-4 border rounded-lg dark:border-gray-700">

                    <h3 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">
                        {{ $siswa->nama }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="p-4 border rounded-lg dark:border-gray-700">
                            <p class="text-sm text-gray-500">Nama Lengkap</p>
                            <p class="text-lg font-medium">{{ $siswa->nama_lengkap }}</p>
                        </div>

                        <div class="p-4 border rounded-lg dark:border-gray-700">
                            <p class="text-sm text-gray-500">NISN</p>
                            <p class="text-lg font-medium">{{ $siswa->nisn }}</p>
                        </div>

                        <div class="p-4 border rounded-lg dark:border-gray-700">
                            <p class="text-sm text-gray-500">Jenis Kelamin</p>
                            <p class="text-lg font-medium">
                                {{ $siswa->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}
                            </p>
                        </div>

                        <div class="p-4 border rounded-lg dark:border-gray-700">
                            <p class="text-sm text-gray-500">Tanggal Lahir</p>
                            <p class="text-lg font-medium">
                                {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d M Y') }}
                            </p>
                        </div>

                        <div class="p-4 border rounded-lg dark:border-gray-700 md:col-span-2">
                            <p class="text-sm text-gray-500">Alamat</p>
                            <p class="text-lg font-medium">{{ $siswa->alamat }}</p>
                        </div>

                        <div class="p-4 border rounded-lg dark:border-gray-700">
                            <p class="text-sm text-gray-500">Jurusan</p>
                            <p class="text-lg font-medium">
                                {{ $siswa->jurusan->nama_jurusan ?? '-' }}
                            </p>
                        </div>

                        <div class="p-4 border rounded-lg dark:border-gray-700">
                            <p class="text-sm text-gray-500">Kelas Aktif</p>
                            <p class="text-lg font-medium">
                               {{ $siswa->Kelas->nama_kelas }}

                            </p>
                        </div>

                        <!-- <div class="p-4 border rounded-lg dark:border-gray-700">
                            <p class="text-sm text-gray-500">Tahun Ajar Aktif</p>
                            <p class="text-lg font-medium">
                               {{ $siswa->nama_tahun_ajaran}}
                            </p>
                        </div> -->
                    </div>
                </div>

                {{-- FORM RIWAYAT --}}
                <div class="p-4 border rounded-lg dark:border-gray-700">

                    <h3 class="text-xl font-semibold mb-4 text-gray-600">
                        Naik Kelas
                    </h3>

                    <form action="{{ route('siswa.storeRiwayat', $siswa->id) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm text-gray-600 mb-1">Tahun Ajar</label>
                            <select name="tahun_ajar_id"
                                class="w-full p-2 border rounded-lg dark:border-gray-700">
                                <option value="">-- Pilih Tahun Ajar --</option>
                                @foreach($tahunAjar as $t)
                                    <option value="{{ $t->id }}">{{ $t->nama_tahun_ajaran }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm text-gray-600 mb-1">Kelas</label>
                            <select name="kelas_id"
                                class="w-full p-2 border rounded-lg dark:border-gray-700">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Simpan
                        </button>
                    </form>

                </div>

            </div>

            {{-- ===================== --}}
            {{-- RIWAYAT KELAS (BAWAH) --}}
            {{-- ===================== --}}
            <h3 class="text-xl font-semibold mt-10 mb-4 text-gray-800">
                Riwayat Kelas
            </h3>

            <div class="bg-white p-4 rounded-lg shadow overflow-x-auto">
    <table class="min-w-full border-collapse text-left">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-3 text-sm font-semibold">No</th>
                <th class="p-3 text-sm font-semibold">Kelas</th>
                <th class="p-3 text-sm font-semibold">Tahun Ajar</th>
                <th class="p-3 text-sm font-semibold">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswa->kelasDetails as $i => $riwayat)
                <tr class="border-t">
                    <td class="p-3">{{ $i + 1 }}</td>

                    <td class="p-3">
                        {{ $riwayat->kelas->nama_kelas }}
                    </td>

                    <td class="p-3">
                        {{ $riwayat->tahunAjar->nama_tahun_ajaran }}
                    </td>

                    {{-- STATUS DALAM KOLOM SENDIRI --}}
                    <td class="p-3">
                        @if($riwayat->status == 'aktif')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                Aktif
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-200 text-gray-700">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-3 text-center text-gray-500">
                        Belum ada riwayat kelas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

            {{-- Tombol Navigasi --}}
            <div class="flex justify-end mt-6">
                <a href="{{ route('siswa.index') }}"
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
