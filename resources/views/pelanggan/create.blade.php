@extends('layouts.app')
@section('content')

<div class="flex justify-center items-start min-h-screen pt-20 bg-gray-50">
    <div class="bg-white border border-gray-200 rounded-xl p-6 w-full max-w-xl">
        {{-- Form --}}
        <form action="/pelanggan" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                    ID Pelanggan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="id_pelanggan"
                       value="{{ old('id_pelanggan') }}"
                       placeholder="Contoh: PLG-001"
                       class="w-full border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-lg px-3 py-2 text-sm outline-none transition">
                @error('id_pelanggan')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Masukkan nama pelanggan"
                       class="w-full border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-lg px-3 py-2 text-sm outline-none transition">
                @error('nama')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Alamat</label>
                <textarea name="alamat" rows="3"
                          placeholder="Masukkan alamat lengkap pelanggan"
                          class="w-full border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-lg px-3 py-2 text-sm outline-none transition resize-none">{{ old('alamat') }}</textarea>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                    No HP <span class="text-red-500">*</span>
                </label>
                <input type="text" name="no_hp"
                       value="{{ old('no_hp') }}"
                       placeholder="Contoh: 0812-3456-7890"
                       class="w-full border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-lg px-3 py-2 text-sm outline-none transition">
                <p class="text-xs text-gray-400 mt-1">Gunakan format nomor aktif yang bisa dihubungi</p>
                @error('no_hp')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-5 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 13 13">
                        <path d="M2 7l3.5 3.5L11 3" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Simpan Pelanggan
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