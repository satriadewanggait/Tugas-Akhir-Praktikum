@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-12 px-4 sm:px-6 lg:px-8" style="background-color: #0b0f19;">
    <div style="max-width: 1100px; margin: auto;">

        {{-- Judul dengan Teks Neon --}}
        <h1 class="text-4xl font-extrabold mb-8 tracking-wider" 
            style="color: #63b3ed; text-shadow: 0 0 10px rgba(99, 179, 237, 0.9), 0 0 20px rgba(99, 179, 237, 0.5);">
            Daftar Mahasiswa
        </h1>

        {{-- Flash message Neon --}}
        @if (session('status'))
            <div class="mb-6 p-4 rounded-lg border-2 border-green-500/70 text-lg font-medium" 
                 style="background-color: #0c4a4a; color: #6ee7b7; box-shadow: 0 0 10px rgba(16, 185, 129, 0.5);">
                {{ session('status') }}
            </div>
        @endif

        {{-- Tombol Tambah Mahasiswa Neon --}}
        <a href="{{ route('mahasiswas.create') }}"
            class="inline-block mb-8 px-6 py-3 font-semibold rounded-full shadow-lg transition duration-300 ease-in-out transform hover:scale-105"
            style="background-color: #4299e1; color: white; text-decoration: none; 
                   box-shadow: 0 0 10px rgba(66, 153, 225, 0.8), 0 0 20px rgba(66, 153, 225, 0.5); border: 1px solid #63b3ed;">
            ➕ Tambah Mahasiswa Baru
        </a>

        {{-- Tabel Daftar Mahasiswa --}}
        <div class="overflow-x-auto rounded-lg border-2 border-blue-500/50" 
             style="box-shadow: 0 0 15px rgba(66, 153, 225, 0.3);">
            <table class="w-full text-left" style="border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #2d3748; color: #a0a4c0;">
                        <th style="border-bottom: 2px solid #4a5568; padding: 12px 16px; width: 5%;" class="text-center">No</th>
                        <th style="border-bottom: 2px solid #4a5568; padding: 12px 16px; width: 30%;">Nama</th>
                        <th style="border-bottom: 2px solid #4a5568; padding: 12px 16px; width: 15%;">NIM</th>
                        <th style="border-bottom: 2px solid #4a5568; padding: 12px 16px; width: 30%;">Fakultas</th>
                        <th style="border-bottom: 2px solid #4a5568; padding: 12px 16px; width: 20%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody style="color: #e2e8f0; background-color: #1a202c;">
                    @foreach ($mahasiswas as $mahasiswa)
                    <tr class="hover:bg-gray-700 transition duration-150 border-t border-gray-700">
                        <td style="padding: 12px 16px;" class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td style="padding: 12px 16px;">
                            {{ $mahasiswa->nama }}
                        </td>
                        <td style="padding: 12px 16px;">
                            {{ $mahasiswa->nim }}
                        </td>
                        <td style="padding: 12px 16px;">
                            {{ $mahasiswa->fakultas }}
                        </td>

                        <td style="padding: 12px 16px;">
                            <div class="flex justify-center items-center space-x-2">

                                {{-- Tombol Detail --}}
                                <a href="{{ route('mahasiswas.show', $mahasiswa) }}"
                                   class="px-4 py-2 text-sm font-medium rounded-full transition duration-200 hover:scale-105"
                                   style="background-color: #3b82f6; color: white; text-decoration: none; box-shadow: 0 0 5px rgba(59, 130, 246, 0.7);">
                                    Detail
                                </a>

                                {{-- Tombol Edit --}}
                                <a href="{{ route('mahasiswas.edit', $mahasiswa) }}"
                                   class="px-4 py-2 text-sm font-medium rounded-full transition duration-200 hover:scale-105"
                                   style="background-color: #10b981; color: white; text-decoration: none; box-shadow: 0 0 5px rgba(16, 185, 129, 0.7);">
                                    Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('mahasiswas.destroy', $mahasiswa) }}"
                                      method="POST" onsubmit="return confirm('Yakin hapus {{ $mahasiswa->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-2 text-sm font-medium rounded-full transition duration-200 hover:scale-105"
                                        style="background-color: #ef4444; color: white; border: none; cursor: pointer; box-shadow: 0 0 5px rgba(239, 68, 68, 0.7);">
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

    </div>
</div>
@endsection