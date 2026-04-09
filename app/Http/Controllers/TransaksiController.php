<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\JenisMobil;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('pelanggan','jenisMobil')->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $mobils = JenisMobil::where('status','tersedia')->get();
        return view('transaksi.create', compact('pelanggans','mobils'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi'=>'required',
            'id_pelanggan'=>'required',
            'id_jenis'=>'required',
            'tanggal_pinjam'=>'required',
            'tanggal_kembali'=>'required'
        ]);

        $mobil = JenisMobil::find($request->id_jenis);
        if(!$mobil || $mobil->status != 'tersedia'){
            return back()->with('error','Mobil sedang dipinjam atau tidak ada!');
        }

        $tglPinjam = Carbon::parse($request->tanggal_pinjam);
        $tglKembali = Carbon::parse($request->tanggal_kembali);
        $lamaHari = $tglPinjam->diffInDays($tglKembali);
        if($lamaHari == 0) $lamaHari = 1;

        $totalBayar = $lamaHari * $mobil->harga_sewa;

        Transaksi::create([
            'id_transaksi'   => $request->id_transaksi,
            'id_pelanggan'   => $request->id_pelanggan,
            'id_jenis'       => $request->id_jenis,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali'=> $request->tanggal_kembali,
            'lama_hari'      => $lamaHari,
            'denda'          => 0,
            'total_bayar'    => $totalBayar,
            'status'         => 'dipinjam'
        ]);

        $mobil->update(['status'=>'dipinjam']);

        return redirect()->route('transaksi.index')->with('success','Transaksi berhasil dibuat');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::find($id);
        if(!$transaksi) return back()->with('error','Transaksi tidak ditemukan!');

        $mobil = JenisMobil::find($transaksi->id_jenis);
        if($mobil) $mobil->update(['status'=>'tersedia']);

        $transaksi->delete();
        return back()->with('success','Transaksi dihapus');
    }

    public function selesai($id)
    {
        $transaksi = Transaksi::find($id);
        if(!$transaksi) return back()->with('error','Transaksi tidak ditemukan!');

        $tglKembali = Carbon::parse($transaksi->tanggal_kembali);
        $tanggalSekarang = Carbon::now();
        $denda = 0;

        if($tanggalSekarang->gt($tglKembali)){
            $hariTerlambat = $tglKembali->diffInDays($tanggalSekarang);
            $denda = $hariTerlambat * 100000;
        }

        $totalBayar = ($transaksi->jenisMobil?->harga_sewa ?? 0) * $transaksi->lama_hari + $denda;

        $transaksi->update([
            'denda' => $denda,
            'total_bayar' => $totalBayar,
            'status' => 'selesai'
        ]);

        $transaksi->jenisMobil?->update(['status'=>'tersedia']);

        return back()->with('success','Transaksi selesai, denda dihitung!');
    }
}