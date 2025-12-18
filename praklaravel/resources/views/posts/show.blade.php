@extends('layouts.app')

@section('content')
<div style="
    max-width:800px; 
    margin:30px auto; 
    background:#ffffff; 
    padding:25px; 
    border-radius:10px; 
    border:1px solid #e5e7eb;
">

    <h1 style="
        font-size:26px; 
        font-weight:bold; 
        margin-bottom:15px;
        color:#1e293b;
    ">
        {{ $post->title }}
    </h1>

    <p style="margin-bottom:15px; color:#334155; line-height:1.7;">
        {{ $post->content }}
    </p>

    <p style="color:#64748b; margin-bottom:20px;">
        Ditulis oleh: 
        <span style="color:#0ea5e9;">
            {{ $post->user->name ?? 'Tidak diketahui' }}
        </span>
    </p>

    {{-- Tombol Kembali --}}
    <a href="{{ route('posts.index') }}" 
       style="
            padding:8px 14px; 
            background:#6c757d; 
            color:white; 
            border-radius:6px; 
            text-decoration:none; 
            display:inline-block; 
            margin-right:6px;
            font-weight:bold;
            transition:0.25s;
       "
       onmouseover="this.style.opacity='0.85'"
       onmouseout="this.style.opacity='1'">
        Kembali
    </a>

    @auth
        @if(Auth::id() == $post->user_id || Auth::user()->is_admin)

            {{-- Tombol Edit --}}
            <a href="{{ route('posts.edit', $post) }}" 
               style="
                    padding:8px 14px; 
                    background:#facc15; 
                    color:black; 
                    border-radius:6px; 
                    text-decoration:none; 
                    display:inline-block; 
                    margin-right:6px;
                    font-weight:bold;
                    transition:0.25s;
               "
               onmouseover="this.style.opacity='0.85'"
               onmouseout="this.style.opacity='1'">
                Edit
            </a>

            {{-- Tombol Hapus --}}
            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        style="
                            padding:8px 14px; 
                            background:#ef4444; 
                            color:white; 
                            border:none; 
                            border-radius:6px; 
                            cursor:pointer;
                            font-weight:bold;
                            transition:0.25s;
                        "
                        onmouseover="this.style.opacity='0.85'"
                        onmouseout="this.style.opacity='1'">
                    Hapus
                </button>
            </form>
        @endif
    @endauth
</div>
@endsection
