<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

            {{-- FORM TAMBAH USER --}}
            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                {{-- NAMA --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Nama</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           required
                           class="w-full px-3 py-2 border rounded">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           required
                           class="w-full px-3 py-2 border rounded dark:text-white">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ROLE --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Role</label>
                    <select name="role"
                            class="w-full px-3 py-2 border rounded"
                            required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" @selected(old('role') == 'admin')>Admin</option>
                        <option value="petugas" @selected(old('role') == 'petugas')>Petugas</option>
                    </select>
                    @error('role')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-3 py-2 border rounded dark:text-white">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-3 py-2 border rounded">
                </div>

                {{-- BUTTON --}}
                <div class="flex justify-end gap-2 mt-6">
                    <a href="{{ route('users.index') }}"
                       class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                        Batal
                    </a>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
