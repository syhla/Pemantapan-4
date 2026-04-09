<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Carbon\Carbon;

class PetugasDashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('pelanggan','jenisMobil');

        // Pencarian nama pelanggan
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        // Ambil semua transaksi
        $transaksi = $query->orderBy('created_at','desc')->get();

        $dendaPerHari = 50000; // nominal denda per hari, ubah sesuai aturan

        // Tambahkan properti denda & totalFinal per transaksi
        $transaksi = $transaksi->map(function($t) use ($dendaPerHari) {
            $tglKembali = Carbon::parse($t->tanggal_kembali);
            $telatHari = Carbon::now()->diffInDays($tglKembali, false);

            $t->denda = (strtolower(trim($t->status)) === 'dipinjam' && $telatHari < 0)
                        ? abs($telatHari) * $dendaPerHari
                        : $t->denda; // tetap pakai denda kalau sudah ada

            $t->totalFinal = $t->total_bayar + $t->denda;
            return $t;
        });

        // Stats cards
        $totalTransaksi = $transaksi->count();

        $sedangDipinjam = $transaksi->filter(fn($t) => strtolower(trim($t->status)) === 'dipinjam')->count();

        $telatKembali = $transaksi->filter(fn($t) => strtolower(trim($t->status)) === 'dipinjam' && $t->denda > 0)->count();

        $totalDenda = $transaksi->sum('denda');

        return view('petugas.dashboard', compact(
            'transaksi',
            'totalTransaksi',
            'sedangDipinjam',
            'telatKembali',
            'totalDenda'
        ));
    }
}