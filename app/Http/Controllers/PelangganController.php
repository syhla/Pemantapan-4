<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        // Ambil pelanggan yang punya transaksi aktif (status dipinjam)
        $pelanggans = Pelanggan::whereHas('transaksis', function($q){
            $q->where('status', 'dipinjam');
        })->get();

        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan'=>'required',
            'nama'=>'required',
            'alamat'=>'required',
            'no_hp'=>'required'
        ]);

        Pelanggan::create($request->all());

        return redirect()->route('pelanggan.index')
            ->with('success','Pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::find($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request,$id)
    {
        Pelanggan::find($id)->update($request->all());

        return redirect()->route('pelanggan.index')
            ->with('success','Pelanggan berhasil diupdate');
    }

    public function destroy($id)
    {
        Pelanggan::find($id)->delete();

        return back()->with('success','Pelanggan dihapus');
    }
}