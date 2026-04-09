<?php

namespace App\Http\Controllers;

// Import model di sini, di luar class
use App\Models\JenisMobil;
use App\Models\Pelanggan;
use App\Models\Transaksi;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Stat card
        $totalMobil = JenisMobil::count();
        $mobilTersedia = JenisMobil::where('status', 'tersedia')->count();
        $mobilDipinjam = JenisMobil::where('status', 'dipinjam')->count();

        // Riwayat gabungan (5 terakhir dari tiap jenis)
        $riwayats = collect();

        // Transaksi baru
        Transaksi::latest()->take(5)->get()->each(function($t) use ($riwayats) {
            $riwayats->push((object)[
                'aktivitas' => 'Transaksi Baru',
                'detail' => ($t->pelanggan?->nama ?? 'N/A') . ' - ' . ($t->jenisMobil?->nama_jenis ?? 'N/A'),
                'created_at' => $t->created_at
            ]);
        });

        // Sort gabungan berdasarkan waktu terbaru
        $riwayats = $riwayats->sortByDesc('created_at');

        // Kirim ke view
        return view('admin.dashboard', compact(
            'totalMobil', 'mobilTersedia', 'mobilDipinjam', 'riwayats'
        ));
    }
}