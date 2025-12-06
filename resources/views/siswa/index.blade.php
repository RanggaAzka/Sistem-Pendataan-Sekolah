<x-app-layout>

    
   

    {{-- HEADER BUTTON --}}
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-xl font-semibold">Daftar Siswa</h1>
        <a href="{{ route('siswa.create') }}"
            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
            + Tambah Siswa
        </a>
    </div>

    {{-- FILTER BAR --}}
     <div class="bg-white shadow rounded-xl p-5 mb-6 border border-gray-200">
        <form class="flex flex-wrap md:flex-nowrap gap-4">
            {{-- Search --}}
            <div class="flex-1">
                <input type="text" name="search" placeholder="Cari nama/NISN..."
                    class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                    value="{{ request('search') }}">
            </div>

            {{-- Jurusan --}}
            <div>
                <select name="jurusan" class="px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id }}" @selected(request('jurusan') == $j->id)>
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Kelas --}}
            <div>
                <select name="kelas" class="px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" @selected(request('kelas') == $k->id)>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Button --}}
            <button class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                Filter
            </button>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-200">
        <x-table>
            <x-slot name="head">
                <th class="p-4 text-left text-sm font-semibold">No</th>
                <th class="p-4 text-left text-sm font-semibold">NISN</th>
                <th class="p-4 text-left text-sm font-semibold">Nama</th>
                <th class="p-4 text-left text-sm font-semibold">Kelas</th>
                <th class="p-4 text-left text-sm font-semibold">Jurusan</th>
                <th class="p-4 text-center text-sm font-semibold w-40">Aksi</th>
            </x-slot>

            <x-slot name="body">
                @forelse($data as $s)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $s->nisn }}</td>
                        <td class="p-3 font-medium">{{ $s->nama_lengkap }}</td>
                        <td class="p-3">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                        <td class="p-3">{{ $s->jurusan->nama_jurusan ?? '-' }}</td>
                        <td class="p-4">
                            <div class="flex items-center justify-center gap-3">

                                <!-- Tombol Edit -->
                                <a href="{{ route('siswa.edit', $s->id) }}"
                                    class="px-3 py-1 text-sm rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                    Edit
                                </a>

                                <a href="{{ route('siswa.show', $s->id) }}"
                                    class="px-3 py-1 text-sm rounded-lg bg-green-100 text-green-700 hover:bg-green-200 transition">
                                    Show
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="px-3 py-1 text-sm rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">Tidak ada data</td>
                    </tr>
                @endforelse
            </x-slot>

            <x-slot name="pagination">
                <div class="p-4">
                    {{ $data->links() }}
                </div>
            </x-slot>
        </x-table>
    </div>
</x-app-layout>