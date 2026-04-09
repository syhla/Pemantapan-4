<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // pakai nama relasi yang bener
        $query = Transaksi::with('pelanggan', 'jenisMobil');

        if ($request->search) {
            $query->whereHas('pelanggan', fn($q) => $q->where('nama', 'like', '%'.$request->search.'%'))
                  ->orWhereHas('jenisMobil', fn($q) => $q->where('nama_jenis', 'like', '%'.$request->search.'%'));
        }

        $transaksis = $query->orderBy('tanggal_pinjam', 'desc')->get();

        return view('laporan.index', compact('transaksis'));
    }
}