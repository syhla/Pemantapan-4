@extends('layouts.app')
@section('content')

<div class="min-h-screen bg-gray-50 p-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Transaksi</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola seluruh transaksi peminjaman</p>
        </div>
        <a href="{{ route('transaksi.create') }}"
           class="inline-flex items-center gap-2 bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 14 14">
                <path d="M7 2v10M2 7h10" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            Tambah Transaksi
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto shadow-sm">
        <table class="w-full text-sm border-collapse min-w-[920px]">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Mobil</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Tgl Pinjam</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Tgl Kembali</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Lama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Total Bayar</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Denda</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status Mobil</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($transaksis as $t)
                <tr class="hover:bg-gray-50 transition-colors">

                    {{-- ID --}}
                    <td class="px-4 py-3 font-mono text-xs text-gray-400">{{ $t->id_transaksi }}</td>

                    {{-- Pelanggan --}}
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-blue-50 text-blue-600 text-xs font-medium flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($t->pelanggan->nama,0,1)) }}{{ strtoupper(substr(strrchr($t->pelanggan->nama,' '),1,1)) }}
                            </div>
                            <span class="font-medium text-gray-900">{{ $t->pelanggan->nama }}</span>
                        </div>
                    </td>

                    {{-- Mobil --}}
                    <td class="px-4 py-3 text-gray-500">{{ $t->jenisMobil->nama_jenis }}</td>

                    {{-- Tanggal --}}
                    <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $t->tanggal_pinjam }}</td>
                    <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $t->tanggal_kembali }}</td>

                    {{-- Lama --}}
                    <td class="px-4 py-3 text-xs text-gray-500">{{ $t->lama_hari }} hari</td>

                    {{-- Total Bayar --}}
                    <td class="px-4 py-3 font-medium text-gray-900">Rp {{ number_format($t->total_bayar,0,',','.') }}</td>

                    {{-- Denda --}}
                    <td class="px-4 py-3 font-mono text-xs {{ $t->denda>0 ? 'text-red-600 font-semibold' : 'text-gray-400' }}">
                        {{ $t->denda>0 ? 'Rp '.number_format($t->denda,0,',','.') : '—' }}
                    </td>

                    {{-- Status Mobil --}}
                    <td class="px-4 py-3">
                        @if($t->jenisMobil->status==='dipinjam')
                            <span class="inline-flex items-center gap-1.5 bg-orange-100 text-orange-700 border border-orange-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                                Dipinjam
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 border border-green-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                Tersedia
                            </span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td class="px-4 py-3">
                        @if($t->jenisMobil->status==='dipinjam')
                            <form action="{{ route('transaksi.selesai',$t->id_transaksi) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin transaksi selesai dan hitung denda?')">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 bg-green-800 hover:bg-green-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg shadow transition-colors">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 13 13">
                                        <path d="M2 7l3.5 3.5L11 3" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Selesai
                                </button>
                            </form>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs text-gray-400">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 13 13">
                                    <path d="M2 7l3.5 3.5L11 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Selesai
                            </span>
                        @endif
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection