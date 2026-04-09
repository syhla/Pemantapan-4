@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Petugas</h1>
            <p class="text-sm text-gray-500 mt-1">Monitoring transaksi peminjaman kendaraan</p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition-shadow">
            <p class="text-xs text-gray-400 mb-1">Total Transaksi</p>
            <p class="text-2xl font-semibold text-gray-900">{{ $totalTransaksi }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition-shadow">
            <p class="text-xs text-gray-400 mb-1">Sedang Dipinjam</p>
            <p class="text-2xl font-semibold text-orange-600">{{ $sedangDipinjam }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition-shadow">
            <p class="text-xs text-gray-400 mb-1">Telat Kembali</p>
            <p class="text-2xl font-semibold text-red-600">{{ $telatKembali }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition-shadow">
            <p class="text-xs text-gray-400 mb-1">Total Denda</p>
            <p class="text-lg font-semibold text-gray-900 mt-0.5">
                Rp {{ number_format($totalDenda, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('petugas.dashboard') }}" class="flex flex-col sm:flex-row gap-2 mb-4">
        <div class="relative flex-1">
            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama pelanggan..."
                   class="w-full border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-full pl-10 pr-4 py-2 text-sm outline-none transition shadow-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 13 13">
                <circle cx="5.5" cy="5.5" r="4" stroke="currentColor" stroke-width="1.5"/>
                <path d="M9 9l2.5 2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </div>
        <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-medium text-sm px-5 py-2 rounded-lg transition-colors shadow-sm">
            Cari
        </button>
    </form>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto shadow-sm">
        <table class="w-full text-sm border-collapse min-w-[900px]">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">ID Transaksi</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Mobil</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Tgl Pinjam</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Tgl Kembali</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Lama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Total Bayar</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Denda</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($transaksi as $t)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 font-mono text-xs text-gray-400">{{ $t->id_transaksi }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-blue-50 text-blue-600 text-xs font-medium flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($t->pelanggan->nama,0,1)) }}{{ strtoupper(substr(strrchr($t->pelanggan->nama,' '),1,1)) }}
                            </div>
                            <span class="font-medium text-gray-900">{{ $t->pelanggan->nama }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $t->jenisMobil->nama_jenis }}</td>
                    <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $t->tanggal_pinjam }}</td>
                    <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $t->tanggal_kembali }}</td>
                    <td class="px-4 py-3 text-xs text-gray-500">{{ $t->lama_hari }} hari</td>
                    <td class="px-4 py-3">
                        @if(strtolower(trim($t->status)) === 'dipinjam' && $t->denda > 0)
                            <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-700 border border-red-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                Telat {{ abs(Carbon\Carbon::now()->diffInDays(Carbon\Carbon::parse($t->tanggal_kembali), false)) }} hari
                            </span>
                        @elseif(strtolower(trim($t->status)) === 'selesai')
                            <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 border border-green-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                                Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-yellow-100 text-yellow-700 border border-yellow-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span>
                                Dipinjam
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-900">Rp {{ number_format($t->totalFinal,0,',','.') }}</td>
                    <td class="px-4 py-3 font-mono text-xs {{ $t->denda > 0 ? 'text-red-600 font-semibold' : 'text-gray-400' }}">
                        {{ $t->denda > 0 ? 'Rp '.number_format($t->denda,0,',','.') : '—' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection