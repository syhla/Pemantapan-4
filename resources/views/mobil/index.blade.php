@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-medium text-gray-900">Data Mobil</h1>
        <p class="text-sm text-gray-400 mt-1">Daftar seluruh armada kendaraan</p>
    </div>
    <a href="/mobil/create"
       class="inline-flex items-center gap-2 bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 14 14">
            <path d="M7 2v10M2 7h10" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        Tambah Mobil
    </a>
</div>

{{-- Table --}}
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">ID</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Nama Mobil</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Harga Sewa</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($mobils as $m)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3.5 font-mono text-xs text-gray-400">{{ $m->id_jenis }}</td>
                <td class="px-4 py-3.5 font-medium text-gray-900">{{ $m->nama_jenis }}</td>
                <td class="px-4 py-3.5 text-gray-500">Rp {{ number_format($m->harga_sewa, 0, ',', '.') }}</td>
                <td class="px-4 py-3.5">
                    @if($m->status === 'tersedia')
                        <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 border border-green-200 text-xs font-medium px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                            Tersedia
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-700 border border-orange-200 text-xs font-medium px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                            Dipinjam
                        </span>
                    @endif
                </td>
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-4">
                        <a href="/mobil/{{ $m->id_jenis }}/edit"
                           class="text-xs font-medium text-blue-600 hover:text-blue-800 transition-colors">
                            Edit
                        </a>
                        <div class="w-px h-3 bg-gray-200"></div>
                        <form action="/mobil/{{ $m->id_jenis }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin hapus mobil ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-xs font-medium text-red-500 hover:text-red-700 transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection