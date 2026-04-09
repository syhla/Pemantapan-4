<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-blue-800 px-8 py-0 flex justify-between items-center h-16 shadow-sm">

    <!-- LOGO -->
    <a href="" class="text-white text-lg font-extrabold tracking-tight">
        Rental<span class="text-blue-300">Mobil</span>
    </a>

    <!-- MENU -->
    <div class="flex items-center gap-1">

        {{-- NAVBAR ADMIN --}}
        @auth
            @if(auth()->user()->role == 'admin')
                <a href="/admin"
                   class="text-blue-100 hover:text-white hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Dashboard
                </a>
                <a href="/mobil"
                   class="text-blue-100 hover:text-white hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Data Mobil
                </a>
                <a href="/pelanggan"
                   class="text-blue-100 hover:text-white hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Data Pelanggan
                </a>
                <a href="/laporan"
                   class="text-blue-100 hover:text-white hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Laporan
                </a>
            @endif
        @endauth

        {{-- NAVBAR PETUGAS --}}
        @auth
            @if(auth()->user()->role == 'petugas')
                <a href="/petugas"
                   class="text-blue-100 hover:text-white hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Dashboard
                </a>
                <a href="/transaksi"
                   class="text-blue-100 hover:text-white hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Transaksi
                </a>
            @endif
        @endauth

        {{-- GUEST --}}
        @guest
            <a href="/login"
               class="bg-white text-blue-800 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-50 transition">
                Login
            </a>
        @endguest

        {{-- LOGOUT --}}
        @auth
            <div class="w-px h-5 bg-blue-600 mx-2"></div>

            <!-- Info user -->
            <span class="text-blue-200 text-sm font-medium mr-2">
                {{ auth()->user()->name }}
                <span class="text-blue-400 text-xs ml-1 capitalize">({{ auth()->user()->role }})</span>
            </span>

            <form action="/logout" method="POST" class="inline">
                @csrf
                <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    Logout
                </button>
            </form>
        @endauth

    </div>
</nav>

<!-- CONTENT -->
<main class="p-8 max-w-7xl mx-auto">
    @yield('content')
</main>

</body>
</html>