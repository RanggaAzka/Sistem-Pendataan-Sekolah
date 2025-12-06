<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Edit User') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
            <form action="{{ route('users.update', $data->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="font-semibold">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $data->name) }}" class="w-full border rounded px-3 py-2">
                    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email', $data->email) }}" class="w-full border rounded px-3 py-2">
                    @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Role</label>
                    <select name="role" class="w-full border rounded px-3 py-2">
                        <option value="admin" @selected(old('role', $data->role) == 'admin')>Admin</option>
                        <!-- tambahkan role lain jika ada -->
                    </select>
                    @error('role') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Password (kosongkan jika tidak ingin mengganti)</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2">
                    @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('users.index') }}" class="mr-2 px-4 py-2 border rounded">Batal</a>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
