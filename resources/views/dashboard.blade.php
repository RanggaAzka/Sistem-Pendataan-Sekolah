<x-app-layout> 
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">

        {{-- ========================= --}}
        {{-- STATISTIC CARDS --}}
        {{-- ========================= --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Card Total Siswa --}}
            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 ">Total Siswa</p>
                        <p class="text-3xl font-bold">{{ $totalSiswa }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                        <svg class="h-8 w-8 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.127a3.001 3.001 0 01-6 0M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m2.343-6.364l.707.707M18 12a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Card Total Jurusan --}}
            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 ">Total Jurusan</p>
                        <p class="text-3xl font-bold">{{ $totalJurusan }}</p>
                    </div>
                    <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                        <svg class="h-8 w-8 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Card Total Kelas --}}
            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 ">Total Kelas</p>
                        <p class="text-3xl font-bold">{{ $totalKelas }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                        <svg class="h-8 w-8 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Card Total User --}}
            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 ">Total User</p>
                        <p class="text-3xl font-bold">{{ $totalUser }}</p>
                    </div>
                    <div class="p-3 bg-yellow-100 dark:bg-yellow-900 rounded-full">
                        <svg class="h-8 w-8 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-4 0-7 2-7 4v1h14v-1c0-2-3-4-7-4z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================= --}}
        {{-- SEARCH + TABLE --}}
        {{-- ========================= --}}
        <div class="mt-10 bg-white p-6 rounded-xl shadow">

            {{-- SEARCH BAR --}}
            <form method="GET" action="{{ route('dashboard') }}" class="mb-4">
                <div class="flex items-center gap-3">
                    <input type="text" name="search" placeholder="Cari siswa..."
                        value="{{ request('search') }}"
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Cari
                    </button>
                </div>
            </form>

            {{-- TABLE --}}
            <div class="overflow-x-auto mt-4">
                <table class="min-w-full border-collapse text-left">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 text-sm font-semibold">No</th>
                            <th class="p-3 text-sm font-semibold">NISN</th>
                            <th class="p-3 text-sm font-semibold">Nama</th>
                            <th class="p-3 text-sm font-semibold">Kelas</th>
                            <th class="p-3 text-sm font-semibold">Jurusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswa as $i => $s)
                            <tr class="border-t dark:border-gray-700">
                                <td class="p-3">{{ $i + 1 }}</td>
                                <td class="p-3">{{ $s->nisn }}</td>
                                <td class="p-3">{{ $s->nama_lengkap }}</td>
                                <td class="p-3">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                                <td class="p-3">{{ $s->jurusan->nama_jurusan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-3 text-center text-gray-500">
                                    Tidak ada data siswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</x-app-layout>
