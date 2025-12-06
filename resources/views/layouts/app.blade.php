<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-900">

<div class="flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-xl h-screen sticky top-0 border-r">
        <div class="p-5 text-2xl font-bold border-b bg-blue-600 hover:bg-blue-700 text-white rounded-br-xl">
            Admin 
        </div>

        <nav class="p-4 space-y-1">

    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}"
       class="
            flex items-center gap-3 px-3 py-2 rounded-lg transition
            border-l-4
            {{ request()->routeIs('dashboard') 
                ? 'bg-indigo-50 border-indigo-500 text-indigo-700 font-semibold' 
                : 'border-transparent text-gray-700 hover:bg-indigo-50' }}
        ">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
             fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2l-7-7-7 7m14 0v10a1 1 0 01-1 1h-3m-4 0h4"/>
        </svg>
        Dashboard
    </a>

    <!-- Tahun Ajar -->
    <a href="{{ route('tahun-ajar.index') }}"
       class="
            flex items-center gap-3 px-3 py-2 rounded-lg transition
            border-l-4
            {{ request()->routeIs('tahun-ajar.index') 
                ? 'bg-indigo-50 border-indigo-500 text-indigo-700 font-semibold' 
                : 'border-transparent text-gray-700 hover:bg-indigo-50' }}
       ">
       <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
             fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 7h18M3 12h18M3 17h18"/>
        </svg>
        Tahun Ajar
    </a>

    <!-- Jurusan -->
    <a href="{{ route('jurusan.index') }}"
       class="
            flex items-center gap-3 px-3 py-2 rounded-lg transition
            border-l-4
            {{ request()->routeIs('jurusan.index*') 
                ? 'bg-indigo-50 border-indigo-500 text-indigo-700 font-semibold' 
                : 'border-transparent text-gray-700 hover:bg-indigo-50' }}
       ">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
             fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        Jurusan
    </a>

    <!-- Kelas -->
    <a href="{{ route('kelas.index') }}"
       class="
            flex items-center gap-3 px-3 py-2 rounded-lg transition
            border-l-4
            {{ request()->routeIs('kelas.*') 
                ? 'bg-indigo-50 border-indigo-500 text-indigo-700 font-semibold' 
                : 'border-transparent text-gray-700 hover:bg-indigo-50' }}
       ">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
             fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 7h18M3 12h18M3 17h18"/>
        </svg>
        Kelas
    </a>

    <!-- Siswa -->
    <a href="{{ route('siswa.index') }}"
       class="
            flex items-center gap-3 px-3 py-2 rounded-lg transition
            border-l-4
            {{ request()->routeIs('siswa.index') 
                ? 'bg-indigo-50 border-indigo-500 text-indigo-700 font-semibold' 
                : 'border-transparent text-gray-700 hover:bg-indigo-50' }}
       ">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
             fill="none" stroke="currentColor" stroke-width="2">
            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-4 0-7 2-7 4v1h14v-1c0-2-3-4-7-4z"/>
        </svg>
        Siswa
    </a>

    <!-- User Management -->
    <a href="{{ route('users.index') }}"
   class="
        flex items-center gap-3 px-3 py-2 rounded-lg transition
        border-l-4
        {{ request()->routeIs('users.*') 
            ? 'bg-indigo-50 border-indigo-500 text-indigo-700 font-semibold' 
            : 'border-transparent text-gray-700 hover:bg-indigo-50' }}
   ">
     <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
             fill="none" stroke="currentColor" stroke-width="2">
            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-4 0-7 2-7 4v1h14v-1c0-2-3-4-7-4z"/>
        </svg>
    User 
</a>
</nav>
    </aside>

    <!-- Content -->
    <main class="flex-1 p-6">

        <!-- TOP NAV -->
        <header class="flex justify-between items-center pb-5 mb-6 border-b">
            <h1 class="text-2xl font-bold text-gray-800">{{ $title ?? '' }}</h1>

            <form action="/logout" method="POST">
                @csrf
                <button class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg shadow transition">
                    Logout
                </button>
            </form>
        </header>

        <!-- Flash Message -->
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        <!-- Content Slot -->
        {{ $slot }}

    </main>
</div>
</body>
</html>
