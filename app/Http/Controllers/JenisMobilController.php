<?php

namespace App\Http\Controllers;

use App\Models\JenisMobil;
use Illuminate\Http\Request;

class JenisMobilController extends Controller
{
    public function index()
    {
        $mobils = JenisMobil::all();
        return view('mobil.index', compact('mobils'));
    }

    public function create()
    {
        return view('mobil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jenis'=>'required',
            'nama_jenis'=>'required',
            'harga_sewa'=>'required'
        ]);

        JenisMobil::create($request->all());

        return redirect()->route('mobil.index')
            ->with('success','Mobil berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mobil = JenisMobil::find($id);
        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request,$id)
    {
        $mobil = JenisMobil::find($id);

        $mobil->update($request->all());

        return redirect()->route('mobil.index')
            ->with('success','Mobil berhasil diupdate');
    }

    public function destroy($id)
    {
        JenisMobil::find($id)->delete();

        return back()->with('success','Mobil dihapus');
    }
}