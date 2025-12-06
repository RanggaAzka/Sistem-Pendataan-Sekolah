<x-app-layout>

<div class="mb-6 flex justify-beetwen">
    <a href="{{ route('jurusan.create') }}"
       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
        + Tambah Jurusan
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden border">
    <table class="w-full border-collapse">
        <thead class="bg-gray-50 border-b text-gray-700">
            <tr>
                <th class="p-4 text-left text-sm font-semibold">No</th>
                <th class="p-4 text-left text-sm font-semibold">Kode</th>
                <th class="p-4 text-left text-sm font-semibold">Nama Jurusan</th>
                <th class="p-4 text-center text-sm font-semibold w-40">Aksi</th>
            </tr>
        </thead>

        <tbody class="text-gray-800">
            @foreach($data as $row)
                <tr class="hover:bg-gray-50 transition border-b">
                    <td class="p-4">{{ $loop->iteration }}</td>
                    <td class="p-4 font-medium">{{ $row->kode_jurusan }}</td>
                    <td class="p-4">{{ $row->nama_jurusan }}</td>

                    <td class="p-4">
                        <div class="flex items-center justify-center gap-3">

                            <!-- Tombol Edit -->
                            <a href="{{ route('jurusan.edit', $row) }}"
                               class="px-3 py-1 text-sm rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form method="POST" action="{{ route('jurusan.destroy', $row) }}">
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

    <!-- Pagination -->
    <div class="p-4 bg-gray-50 border-t">
        {{ $data->links() }}
    </div>
</div>

</x-app-layout>
