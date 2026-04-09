<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Rental Mobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex">

    <!-- KIRI: BRANDING -->
    <div class="hidden lg:flex w-1/2 bg-blue-800 flex-col justify-between p-12 relative overflow-hidden">

        <!-- Dekorasi lingkaran -->
        <div class="absolute -top-20 -left-20 w-80 h-80 bg-blue-700 rounded-full opacity-50"></div>
        <div class="absolute -bottom-24 -right-16 w-96 h-96 bg-blue-900 rounded-full opacity-60"></div>
        <div class="absolute top-1/2 right-0 w-48 h-48 bg-blue-600 rounded-full opacity-30 -translate-y-1/2"></div>

        <!-- Logo -->
        <div class="relative z-10">
            <span class="text-white text-2xl font-extrabold tracking-tight">
                Rental<span class="text-blue-300">Mobil</span>
            </span>
        </div>

        <!-- Teks tengah -->
        <div class="relative z-10">
            <p class="text-blue-200 text-sm font-medium uppercase tracking-widest mb-4">Sistem Internal</p>
            <h2 class="text-white text-4xl font-extrabold leading-tight mb-4">
                Selamat datang<br>kembali 👋
            </h2>
            <p class="text-blue-200 text-base leading-relaxed max-w-sm">
                Masuk untuk mengelola data armada, transaksi, dan pelanggan rental mobil.
            </p>
        </div>

        <!-- Footer kiri -->
        <div class="relative z-10">
            <p class="text-blue-400 text-xs">&copy; {{ date('Y') }} Rental Mobil</p>
        </div>
    </div>

    <!-- KANAN: FORM LOGIN -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">

            <!-- Logo mobile -->
            <div class="lg:hidden mb-8 text-center">
                <span class="text-blue-800 text-2xl font-extrabold tracking-tight">
                    Rental<span class="text-blue-400">Mobil</span>
                </span>
            </div>

            <!-- Judul -->
            <div class="mb-8">
                <h1 class="text-gray-900 text-3xl font-extrabold mb-1">Login</h1>
                <p class="text-gray-400 text-sm">Masukkan email dan password akun Anda.</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Email
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="contoh@email.com"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('email') border-red-400 @enderror"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Password
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('password') border-red-400 @enderror"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Login -->
                <button
                    type="submit"
                    class="w-full bg-blue-800 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl text-sm transition flex items-center justify-center gap-2 mt-2">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                    </svg>
                    Masuk ke Sistem
                </button>

            </form>
        </div>
    </div>

</body>
</html>