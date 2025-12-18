@extends('layouts.app')

@section('content')
<div style="max-width:900px; margin:30px auto;">

    <h1 style="
        font-size:28px; 
        font-weight:bold; 
        margin-bottom:20px; 
        color:#e11d48; /* merah premium */
    ">
        Daftar Post
    </h1>

    @auth
        <a href="{{ route('posts.create') }}" 
           style="
                padding:8px 14px; 
                background:#b91c1c; /* merah gelap */
                color:white; 
                font-weight:bold;
                border-radius:6px; 
                text-decoration:none; 
                display:inline-block; 
                margin-bottom:15px;
                transition:0.25s;
           "
           onmouseover="this.style.opacity='0.85'"
           onmouseout="this.style.opacity='1'">
            + Buat Post Baru
        </a>
    @endauth

    @foreach ($posts as $post)
        <div style="
            background:#111111; 
            padding:18px; 
            border-radius:10px; 
            border:1px solid #3f3f46; /* abu premium */
            margin-bottom:18px;
        ">
            <h3 style="
                font-size:22px; 
                font-weight:bold; 
                margin-bottom:8px; 
                color:#e11d48; /* merah elegan */
            ">
                {{ $post->title }}
            </h3>

            <p style="margin-bottom:10px; color:#d1d5db; line-height:1.6;">
                {{ Str::limit($post->content, 150) }}
            </p>

            <small style="color:#9ca3af;">
                Ditulis oleh: 
                <span style="color:#f87171;">
                    {{ $post->user->name ?? 'Tidak diketahui' }}
                </span>
            </small>

            <div style="margin-top:12px;">

                {{-- Tombol Lihat --}}
                <a href="{{ route('posts.show', $post) }}" 
                   style="
                        padding:6px 12px; 
                        background:#b91c1c; 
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
                    Lihat
                </a>

                {{-- Tombol Edit --}}
                @if(Auth::id() == $post->user_id || Auth::user()->is_admin)
                    <a href="{{ route('posts.edit', $post) }}" 
                       style="
                            padding:6px 12px; 
                            background:#f59e0b; /* kuning elegan */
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
                                    padding:6px 12px; 
                                    background:#dc2626; /* merah danger */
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
            </div>
        </div>
    @endforeach
</div>
@endsection
