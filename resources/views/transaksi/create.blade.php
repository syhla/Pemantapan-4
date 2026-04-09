@extends('layouts.app')
@section('content')

<div class="max-w-2xl mx-auto mt-6">

    <h1 class="text-2xl font-bold mb-6 text-gray-900">Tambah Transaksi</h1>

    <form action="{{ route('transaksi.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-md space-y-4">
        @csrf

        {{-- ID Transaksi --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">ID Transaksi</label>
            <input type="text" name="id_transaksi" value="{{ old('id_transaksi') }}"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-blue-400 focus:ring-1 focus:ring-blue-100 outline-none transition">
            @error('id_transaksi')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Pilih Pelanggan --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Pelanggan</label>
            <select name="id_pelanggan"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-blue-400 focus:ring-1 focus:ring-blue-100 outline-none transition">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggans as $p)
                    <option value="{{ $p->id_pelanggan }}" {{ old('id_pelanggan') == $p->id_pelanggan ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
            @error('id_pelanggan')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Pilih Mobil --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Mobil</label>
            <select name="id_jenis"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-blue-400 focus:ring-1 focus:ring-blue-100 outline-none transition">
                <option value="">-- Pilih Mobil --</option>
                @foreach($mobils as $m)
                    <option value="{{ $m->id_jenis }}" {{ old('id_jenis') == $m->id_jenis ? 'selected' : '' }}>
                        {{ $m->nama_jenis }} - Rp {{ number_format($m->harga_sewa,0,',','.') }}/hari
                    </option>
                @endforeach
            </select>
            @error('id_jenis')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tanggal Pinjam --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-blue-400 focus:ring-1 focus:ring-blue-100 outline-none transition">
            @error('tanggal_pinjam')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tanggal Kembali --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-blue-400 focus:ring-1 focus:ring-blue-100 outline-none transition">
            @error('tanggal_kembali')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit Button --}}
        <div class="pt-4">
            <button type="submit"
                    class="w-full inline-flex justify-center items-center gap-2 bg-blue-900 hover:bg-blue-800 text-white font-medium text-sm px-4 py-2.5 rounded-lg shadow transition-colors">
                Simpan Transaksi
            </button>
        </div>

    </form>

</div>

@endsection