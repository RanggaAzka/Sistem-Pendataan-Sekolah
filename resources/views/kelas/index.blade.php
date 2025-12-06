<x-app-layout>

<div class="flex justify-between items-center mb-6">

    <a href="{{ route('kelas.create') }}" 
       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
        + Tambah Kelas
    </a>
</div>

<div class="bg-white shadow rounded-xl overflow-hidden border border-gray-200">

    <table class="min-w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="p-4 text-left text-sm font-semibold text-gray-700">No</th>
                <th class="p-4 text-left text-sm font-semibold text-gray-700">Nama Kelas</th>
                <th class="p-4 text-left text-sm font-semibold text-gray-700">Level</th>
                <th class="p-4 text-left text-sm font-semibold text-gray-700">Jurusan</th>
                <th class="p-4 text-center text-sm font-semibold w-40">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @foreach($data as $row)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 text-sm">{{ $loop->iteration }}</td>
                    <td class="p-4 text-sm font-medium text-gray-800">{{ $row->nama_kelas }}</td>
                    <td class="p-4 text-sm">{{ $row->level_kelas }}</td>
                    <td class="p-4 text-sm">{{ $row->jurusan->nama_jurusan }}</td>

                   <td class="p-4">
                        <div class="flex items-center justify-center gap-3">

                            <!-- Tombol Edit -->
                            <a href="{{ route('kelas.edit', $row) }}"
                               class="px-3 py-1 text-sm rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form method="POST" action="{{ route('kelas.destroy', $row) }}">
                                @csrf
                                @method('DELETE')

                                <button class="px-3 py-1 text-sm rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="px-4 py-3 bg-gray-50 border-t">
        {{ $data->links() }}
    </div>

</div>

</x-app-layout>
