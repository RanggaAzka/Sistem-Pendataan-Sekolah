<x-app-layout>

    <div class="flex justify-between items-center mb-6">

        <a href="{{ route('tahun-ajar.create') }}"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
            + Tambah Tahun Ajar
        </a>
    </div>


    <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">

        <table class="w-full border-collapse">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr class="text-left">
                    <th class="p-4 text-left text-sm font-semibold">No</th>
                    <th class="p-4 text-left text-sm font-semibold">Kode Tahun Ajar</th>
                    <th class="p-4 text-left text-sm font-semibold">Nama Tahun Ajar</th>
                    <th class="p-4 font-semibold text-gray-600 text-center w-32">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @foreach($data as $row)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 text-gray-700">{{ $loop->iteration }}</td>

                        <td class="p-4 text-gray-700 font-medium">
                            {{ $row->kode_tahun_ajara }}
                        </td>

                        <td class="p-4 text-gray-700">
                            {{ $row->nama_tahun_ajaran }}
                        </td>

                        <td class="p-4">
                            <div class="flex items-center justify-center gap-3">

                                <!-- Tombol Edit -->
                                <a href="{{ route('tahun-ajar.edit', $row->id) }}"
                                    class="px-3 py-1 text-sm rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                    Edit
                                </a>

                                <!-- Tombol Hapus -->
                                <form method="POST" action="{{ route('tahun-ajar.destroy', $row->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        class="px-3 py-1 text-sm rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

        <div class="p-4 bg-gray-50 border-t">
            {{ $data->links() }}
        </div>

    </div>

</x-app-layout>