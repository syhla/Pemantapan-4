@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-medium text-gray-900">Laporan Transaksi</h1>
        <p class="text-sm text-gray-400 mt-1">Riwayat seluruh peminjaman kendaraan</p>
    </div>
</div>

{{-- Search --}}
<form method="GET" action="{{ route('laporan.index') }}" class="flex gap-2 mb-5">
    <div class="relative flex-1">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 13 13">
            <circle cx="5.5" cy="5.5" r="4" stroke="currentColor" stroke-width="1.5"/>
            <path d="M9 9l2.5 2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="Cari pelanggan atau mobil..."
               class="w-full border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-lg pl-9 pr-3 py-2 text-sm outline-none transition">
    </div>
    <button type="submit"
            class="inline-flex items-center gap-2 bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        Cari
    </button>
</form>

{{-- Table --}}
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider w-10">No</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Nama Pelanggan</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Mobil</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Tanggal Pinjam</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Tanggal Kembali</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Total Bayar</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Denda</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($transaksis as $no => $t)
            <tr class="hover:bg-gray-50 transition-colors">

                {{-- No --}}
                <td class="px-4 py-3.5 font-mono text-xs text-gray-400">{{ $no + 1 }}</td>

                {{-- Nama Pelanggan --}}
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 text-xs font-medium flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($t->pelanggan?->nama ?? 'N',0,1)) }}{{ strtoupper(substr(strrchr($t->pelanggan?->nama ?? '', ' '),1,1)) }}
                        </div>
                        <span class="font-medium text-gray-900">{{ $t->pelanggan?->nama ?? 'N/A' }}</span>
                    </div>
                </td>

                {{-- Mobil --}}
                <td class="px-4 py-3.5 text-gray-500">{{ $t->jenisMobil?->nama_jenis ?? 'N/A' }}</td>

                {{-- Tanggal --}}
                <td class="px-4 py-3.5 font-mono text-xs text-gray-500">{{ $t->tanggal_pinjam }}</td>
                <td class="px-4 py-3.5 font-mono text-xs text-gray-500">{{ $t->tanggal_kembali ?? '—' }}</td>

                {{-- Total Bayar --}}
                <td class="px-4 py-3.5 font-medium text-gray-900">
                    Rp {{ number_format($t->total_bayar ?? 0,0,',','.') }}
                </td>

                {{-- Denda --}}
                <td class="px-4 py-3.5 font-mono text-xs {{ ($t->denda ?? 0) > 0 ? 'text-red-600 font-semibold' : 'text-gray-400' }}">
                    {{ ($t->denda ?? 0) > 0 ? 'Rp '.number_format($t->denda,0,',','.') : '—' }}
                </td>

                {{-- Status --}}
                <td class="px-4 py-3.5">
                    @php
                        $badge = match($t->status ?? '') {
                            'dipinjam' => ['bg-orange-50 text-orange-700 border border-orange-200','bg-orange-500','Dipinjam'],
                            'selesai'  => ['bg-green-50 text-green-700 border border-green-200','bg-green-500','Selesai'],
                            default    => ['bg-gray-100 text-gray-500 border border-gray-200','bg-gray-400','Belum Diproses'],
                        };
                    @endphp
                    <span class="inline-flex items-center gap-1.5 {{ $badge[0] }} text-xs font-medium px-2.5 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full {{ $badge[1] }}"></span>
                        {{ $badge[2] }}
                    </span>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection