@extends('layouts.app')

@section('content')
{{-- Membungkus konten dalam latar belakang gelap untuk efek neon --}}
<div class="min-h-screen bg-gray-900 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    
    {{-- Kontainer Utama: Diberi style neon biru --}}
    <div class="max-w-xl mx-auto bg-gray-800 p-8 rounded-2xl shadow-2xl border-2 border-blue-500/70 transition-all duration-300 
                shadow-blue-500/50 hover:shadow-blue-400/70" 
         style="background-color: #1a202c; box-shadow: 0 0 20px rgba(66, 153, 225, 0.7), 0 0 50px rgba(66, 153, 225, 0.3);">
        
        {{-- Judul dengan Teks Neon --}}
        <h1 class="text-3xl font-extrabold text-blue-400 mb-6 tracking-wider" 
            style="text-shadow: 0 0 10px rgba(99, 179, 237, 0.9), 0 0 20px rgba(99, 179, 237, 0.5);">
            <span class="text-purple-400">👤</span> Detail Mahasiswa
        </h1>

        {{-- Daftar Detail --}}
        <ul class="space-y-4 text-lg p-6 rounded-lg border border-blue-600/50" 
            style="color: #e2e8f0; background-color: #2d3748;">
            
            <li class="border-b border-gray-600 pb-2">
                <strong class="text-purple-400">Nama:</strong> {{ $mahasiswa->nama }}
            </li>
            <li class="border-b border-gray-600 pb-2">
                <strong class="text-purple-400">NIM:</strong> {{ $mahasiswa->nim }}
            </li>
            <li class="border-b border-gray-600 pb-2">
                <strong class="text-purple-400">Fakultas:</strong> {{ $mahasiswa->fakultas }}
            </li>
            {{-- Tambahkan style untuk created_at dan updated_at agar tidak terlalu terang --}}
            <li class="pt-2 text-sm text-gray-400">
                <strong>Dibuat:</strong> {{ $mahasiswa->created_at->format('d M Y, H:i') }}
            </li>
            <li class="text-sm text-gray-400">
                <strong>Diubah:</strong> {{ $mahasiswa->updated_at->format('d M Y, H:i') }}
            </li>
        </ul>

        <div class="flex gap-4 mt-8">
            {{-- Tombol Edit (Green Neon) --}}
            <a href="{{ route('mahasiswas.edit', $mahasiswa) }}"
                class="px-6 py-2 bg-green-600 text-white rounded-full font-bold shadow-lg transition duration-300 ease-in-out transform hover:scale-105"
                style="background-color: #10b981; box-shadow: 0 0 10px rgba(16, 185, 129, 0.6), 0 0 20px rgba(16, 185, 129, 0.3); border: 1px solid #34d399;">
                Edit
            </a>

            {{-- Tombol Kembali (Gray/Outline Neon) --}}
            <a href="{{ route('mahasiswas.index') }}"
                class="px-6 py-2 border-2 rounded-full text-gray-400 transition duration-300 hover:text-blue-300 hover:border-blue-700" 
                style="border-color: #4a5568; background-color: #2d3748;">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection