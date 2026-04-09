@extends('layouts.app')
@section('content')

<div class="flex justify-center items-start min-h-screen pt-20 bg-gray-50">
    <div class="bg-white border border-gray-200 rounded-xl p-6 w-full max-w-xl">
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-medium text-gray-900">Edit Pelanggan</h1>
            <p class="text-sm text-gray-400 mt-1">Perbarui informasi pelanggan yang sudah ada</p>
        </div>

        {{-- Form --}}
        <form action="/pelanggan/{{ $pelanggan->id_pelanggan }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                    ID Pelanggan
                    <span class="inline-flex items-center gap-1 text-xs text-gray-400 bg-gray-100 border border-gray-200 px-2 py-0.5 rounded-full ml-1">
                        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 10 10">
                            <rect x="2" y="4" width="6" height="5" rx="1" stroke="currentColor" stroke-width="1"/>
                            <path d="M3.5 4V3a1.5 1.5 0 013 0v1" stroke="currentColor" stroke-width="1"/>
                        </svg>
                        Tidak bisa diubah
                    </span>
                </label>
                <input type="text" value="{{ $pelanggan->id_pelanggan }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-400 cursor-not-allowed"
                       disabled>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama"
                       value="{{ old('nama', $pelanggan->nama) }}"
                       class="w-full border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-lg px-3 py-2 text-sm outline-none transition">
                @error('nama')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Alamat</label>
                <textarea name="alamat" rows="3"
                          class="w-full border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-lg px-3 py-2 text-sm outline-none transition resize-none">{{ old('alamat', $pelanggan->alamat) }}</textarea>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                    No HP <span class="text-red-500">*</span>
                </label>
                <input type="text" name="no_hp"
                       value="{{ old('no_hp', $pelanggan->no_hp) }}"
                       class="w-full border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-lg px-3 py-2 text-sm outline-none transition">
                <p class="text-xs text-gray-400 mt-1">Gunakan format nomor aktif yang bisa dihubungi</p>
                @error('no_hp')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-5 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-green-800 hover:bg-green-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 13 13">
                        <path d="M2 7l3.5 3.5L11 3" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Update Pelanggan
                </button>
                <a href="/pelanggan"
                   class="text-sm font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-4 py-2.5 rounded-lg transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection