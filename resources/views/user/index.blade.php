<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Manajemen User
        </h2>
    </x-slot>

    <div class="py-6">

        {{-- CARD WRAPPER --}}
        <div class="bg-white rounded-xl p-6 shadow mb-6">

            {{-- HEADER & BUTTON --}}
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold">Daftar User</h3>

                <div class="mb-6 flex justify-beetwen">
    <a href="{{ route('users.create') }}"
       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
        + Tambah User
    </a>
</div>
            </div>

            {{-- SEARCH FORM --}}
            <form method="GET" class="mb-4">
                <input type="text" name="search"
                       placeholder="Cari nama / email"
                       value="{{ request('search') }}"
                       class="px-3 py-2 border rounded w-64">

                <button class="px-4 py-2 bg-blue-600 text-white rounded ml-2">
                    Cari
                </button>
            </form>

            {{-- TABLE USER --}}
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead class="bg-gray-100 ">
                        <tr class="text-left">
                            <th class="p-4 text-left text-sm font-semibold">Usename</th>
                            <th class="p-4 text-left text-sm font-semibold">Email</th>
                            <!-- <th class="p-4 text-left text-sm font-semibold">Role</th> -->
                            <th class="p-4 text-left text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-800">
                        @forelse ($data as $user)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3">{{ $user->name }}</td>
                                <td class="p-3">{{ $user->email }}</td>
                                <!-- <td class="p-3 capitalize">{{ $user->role }}</td> -->

                                <td class="p-3 flex gap-2">

                                    {{-- EDIT --}}
                                   <a href="{{ route('users.edit', $user->id) }}"
                               class="px-3 py-1 text-sm rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                Edit
                            </a>

                                    {{-- DELETE --}}
                                    

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-500">
                                    Tidak ada user ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</x-app-layout>
