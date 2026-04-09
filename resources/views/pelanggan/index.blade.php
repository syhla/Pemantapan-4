@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-medium text-gray-900">Data Pelanggan</h1>
        <p class="text-sm text-gray-400 mt-1">Daftar seluruh pelanggan terdaftar</p>
    </div>
    <a href="/pelanggan/create"
       class="inline-flex items-center gap-2 bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 14 14">
            <path d="M7 2v10M2 7h10" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        Tambah Pelanggan
    </a>
</div>

{{-- Table --}}
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">ID</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Nama</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Alamat</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">No HP</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($pelanggans as $p)
            <tr class="hover:bg-gray-50 transition-colors">

                {{-- ID --}}
                <td class="px-4 py-3.5 font-mono text-xs text-gray-400">
                    {{ $p->id_pelanggan }}
                </td>

                {{-- Nama + Avatar --}}
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 text-xs font-medium flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($p->nama, 0, 1)) }}{{ strtoupper(substr(strrchr($p->nama, ' '), 1, 1)) }}
                        </div>
                        <span class="font-medium text-gray-900">{{ $p->nama }}</span>
                    </div>
                </td>

                {{-- Alamat --}}
                <td class="px-4 py-3.5 text-gray-500">
                    {{ $p->alamat }}
                </td>

                {{-- No HP --}}
                <td class="px-4 py-3.5 font-mono text-xs text-gray-500">
                    @php
                        $hp = $p->no_hp;

                        // Hilangkan semua karakter selain angka
                        $hp = preg_replace('/[^0-9]/', '', $hp);

                        // Tambahkan +62 jika belum ada
                        if(substr($hp,0,1) === '0'){
                            $hp = '+62'.substr($hp,1);
                        } elseif(substr($hp,0,2) !== '62' && substr($hp,0,3) !== '+62'){
                            $hp = '+62'.$hp;
                        }

                        // Format dengan spasi, misal: +62 812 3456 7890
                        $hp_formatted = preg_replace('/(\+62)(\d{2,3})(\d{3,4})(\d{3,4})/', '$1 $2 $3 $4', $hp);
                    @endphp
                    {{ $hp_formatted }}
                </td>
                {{-- Aksi --}}
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-4">
                        <a href="/pelanggan/{{ $p->id_pelanggan }}/edit"
                           class="text-xs font-medium text-blue-600 hover:text-blue-800 transition-colors">
                            Edit
                        </a>
                        <div class="w-px h-3 bg-gray-200"></div>
                        <form action="/pelanggan/{{ $p->id_pelanggan }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin hapus pelanggan ini?')">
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