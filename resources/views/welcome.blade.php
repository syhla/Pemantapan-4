<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

    <!-- NAVBAR -->
    <nav class="bg-blue-800 px-10 py-4 flex justify-between items-center">
        <div class="text-white text-xl font-bold tracking-tight">
            Rental<span class="text-blue-300">Mobil</span>
        </div>
    </nav>

    <!-- HERO -->
    <section class="bg-blue-800 px-10 py-20 text-center">
        <h1 class="text-white text-5xl font-extrabold mb-4 leading-tight">Rental Mobil</h1>
        <p class="text-blue-200 text-base max-w-md mx-auto mb-9 leading-relaxed">
            Kelola armada, pelanggan, dan transaksi penyewaan kendaraan dengan mudah, cepat, dan terorganisir.
        </p>
        <a href="/login"
           class="inline-flex items-center gap-2 bg-white text-blue-800 px-8 py-3.5 rounded-xl text-base font-bold hover:bg-blue-50 transition">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
            </svg>
            Masuk ke Sistem
        </a>
    </section>

    <!-- FITUR YANG DILEGAL -->
    <section class="px-10 py-14 bg-white border-t border-gray-100">
        <div class="max-w-5xl mx-auto">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-widest mb-2">Yang Bisa Dikelola</p>
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Fitur Sistem</h2>

            <div class="grid grid-cols-3 gap-4">

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                    <div class="w-10 h-10 bg-blue-800 rounded-xl flex items-center justify-center mb-4">
                        <svg width="18" height="18" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <h4 class="text-blue-900 font-bold text-sm mb-2">Data Transaksi</h4>
                    <p class="text-blue-600 text-xs leading-relaxed">Kelola semua transaksi penyewaan kendaraan.</p>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                    <div class="w-10 h-10 bg-blue-800 rounded-xl flex items-center justify-center mb-4">
                        <svg width="18" height="18" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h11a2 2 0 012 2v3"/>
                            <rect x="9" y="11" width="14" height="10" rx="2"/>
                            <circle cx="12" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                        </svg>
                    </div>
                    <h4 class="text-blue-900 font-bold text-sm mb-2">Data Mobil</h4>
                    <p class="text-blue-600 text-xs leading-relaxed">Tambah, edit, dan pantau status armada kendaraan.</p>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                    <div class="w-10 h-10 bg-blue-800 rounded-xl flex items-center justify-center mb-4">
                        <svg width="18" height="18" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <line x1="18" y1="20" x2="18" y2="10"/>
                            <line x1="12" y1="20" x2="12" y2="4"/>
                            <line x1="6" y1="20" x2="6" y2="14"/>
                        </svg>
                    </div>
                    <h4 class="text-blue-900 font-bold text-sm mb-2">Data Pelanggan</h4>
                    <p class="text-blue-600 text-xs leading-relaxed">Kelola informasi pelanggan dan histori penyewaan.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-gray-900 py-6 text-center">
        <p class="text-gray-500 text-sm">
            &copy; {{ date('Y') }} <span class="text-blue-400">Rental Mobil</span> &middot; Sistem Internal
        </p>
    </footer>

</body>
</html>