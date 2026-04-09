@extends('layouts.app')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-extrabold text-gray-900">Dashboard Admin</h1>
    <p class="text-gray-400 text-sm mt-1">Ringkasan data armada kendaraan</p>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-3 gap-5 mb-8">

    <div class="bg-white border border-gray-200 rounded-2xl p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
            <svg width="22" height="22" fill="none" stroke="#374151" stroke-width="2" viewBox="0 0 24 24">
                <path d="M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h11a2 2 0 012 2v3"/>
                <rect x="9" y="11" width="14" height="10" rx="2"/>
                <circle cx="12" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Total Mobil</p>
            <p class="text-3xl font-extrabold text-gray-900">{{ $totalMobil }}</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center shrink-0">
            <svg width="22" height="22" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Tersedia</p>
            <p class="text-3xl font-extrabold text-green-600">{{ $mobilTersedia }}</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center shrink-0">
            <svg width="22" height="22" fill="none" stroke="#1d4ed8" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Dipinjam</p>
            <p class="text-3xl font-extrabold text-blue-700">{{ $mobilDipinjam }}</p>
        </div>
    </div>

</div>

{{-- RIWAYAT TERBARU --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h2 class="text-base font-extrabold text-gray-900">Riwayat Terbaru</h2>
            <p class="text-xs text-gray-400 mt-0.5">Aktivitas terkini pada sistem</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider w-12">No</th>
                    <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Aktivitas</th>
                    <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Detail</th>
                    <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($riwayats as $no => $r)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-400 text-xs font-mono">{{ $no + 1 }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold px-2.5 py-1 rounded-full">
                            {{ $r->aktivitas }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $r->detail }}</td>
                    <td class="px-6 py-4 text-gray-400 text-xs whitespace-nowrap">
                        {{ $r->created_at->format('d M Y H:i') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection