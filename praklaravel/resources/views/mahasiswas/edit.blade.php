@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8" style="background-color: #0b0f19;">
    {{-- Kontainer Utama dengan Efek Neon Biru/Ungu --}}
    <div class="max-w-xl w-full bg-gray-800 p-8 rounded-2xl border-2 border-blue-500/70 transition-all duration-300 
                shadow-3xl shadow-blue-500/50 hover:shadow-blue-400/70" 
         style="background-color: #1a202c; box-shadow: 0 0 20px rgba(66, 153, 225, 0.7), 0 0 50px rgba(66, 153, 225, 0.3);">
        
        {{-- Judul dengan Teks Neon --}}
        <h1 class="text-3xl font-extrabold mb-8 text-center tracking-wider transition-colors duration-300" 
            style="color: #63b3ed; text-shadow: 0 0 10px rgba(99, 179, 237, 0.9), 0 0 20px rgba(99, 179, 237, 0.5);">
            <span style="color: #9f7aea;">✏</span> Edit Data Mahasiswa
        </h1>

        {{-- Menampilkan error validasi jika ada --}}
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg border-2 border-red-500/70" 
                 style="background-color: #3b0000; color: #ff8a8a; box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mahasiswas.update', $mahasiswa->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block font-semibold mb-2 text-lg" style="color: #63b3ed;">Nama</label>
                {{-- Input Field Neon --}}
                <input type="text" id="nama" name="nama"
                    value="{{ old('nama', $mahasiswa->nama) }}" required
                    class="w-full bg-gray-700 text-white border-2 border-blue-500 rounded-lg px-4 py-3 placeholder-gray-400
                           focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-400 transition duration-300"
                    style="background-color: #2d3748; border-color: #4299e1; box-shadow: 0 0 8px rgba(66, 153, 225, 0.4);">
            </div>

            <div>
                <label for="nim" class="block font-semibold mb-2 text-lg" style="color: #63b3ed;">NIM</label>
                <input type="text" id="nim" name="nim"
                    value="{{ old('nim', $mahasiswa->nim) }}" required
                    class="w-full bg-gray-700 text-white border-2 border-blue-500 rounded-lg px-4 py-3 placeholder-gray-400
                           focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-400 transition duration-300"
                    style="background-color: #2d3748; border-color: #4299e1; box-shadow: 0 0 8px rgba(66, 153, 225, 0.4);">
            </div>

            <div>
                <label for="fakultas" class="block font-semibold mb-2 text-lg" style="color: #63b3ed;">Fakultas</label>
                <input type="text" id="fakultas" name="fakultas"
                    value="{{ old('fakultas', $mahasiswa->fakultas) }}" required
                    class="w-full bg-gray-700 text-white border-2 border-blue-500 rounded-lg px-4 py-3 placeholder-gray-400
                           focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-400 transition duration-300"
                    style="background-color: #2d3748; border-color: #4299e1; box-shadow: 0 0 8px rgba(66, 153, 225, 0.4);">
            </div>

            <div class="flex justify-between pt-6">
                {{-- Tombol Batal --}}
                <a href="{{ route('mahasiswas.index') }}"
                    class="px-6 py-2 border-2 rounded-full text-gray-400 transition duration-300
                           hover:text-blue-300 hover:border-blue-700" 
                    style="border-color: #4a5568; background-color: #2d3748;">
                    Batal
                </a>

                {{-- Tombol Perbarui Data dengan Efek Neon Kuat --}}
                <button type="submit"
                    class="px-8 py-3 bg-blue-600 text-white font-bold rounded-full shadow-lg transition duration-300 ease-in-out transform hover:scale-105"
                    style="background-color: #4299e1; box-shadow: 0 0 15px rgba(66, 153, 225, 0.8), 0 0 30px rgba(66, 153, 225, 0.5); border: 1px solid #63b3ed;">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection