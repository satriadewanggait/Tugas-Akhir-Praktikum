@extends('layouts.app')

@section('content')
<div style="
    max-width:850px; 
    margin:30px auto; 
    background:#111111; 
    padding:25px; 
    border-radius:10px; 
    border:1px solid #3f3f46; 
">

    <h1 style="
        font-size:26px; 
        font-weight:bold; 
        margin-bottom:20px; 
        color:#e11d48;
    ">
        Edit Post: {{ $post->title }}
    </h1>

    @if ($errors->any())
        <div style="
            background:rgba(220,38,38,0.15); 
            color:#ef4444; 
            padding:12px; 
            border-radius:6px; 
            margin-bottom:15px; 
            border:1px solid rgba(220,38,38,0.4);
        ">
            <ul style="margin:0; padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li style="color:#f87171;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Judul --}}
        <div style="margin-bottom:15px;">
            <label for="title" 
                style="display:block; font-weight:bold; margin-bottom:6px; color:#e11d48;">
                Judul Post
            </label>

            <input type="text" id="title" name="title" 
                value="{{ old('title', $post->title) }}" required
                style="
                    width:100%; 
                    padding:10px; 
                    background:#18181b; 
                    border:1px solid #3f3f46; 
                    color:#e4e4e7; 
                    border-radius:6px;
                ">
        </div>

        {{-- Konten --}}
        <div style="margin-bottom:15px;">
            <label for="content" 
                style="display:block; font-weight:bold; margin-bottom:6px; color:#e11d48;">
                Isi Konten
            </label>

            <textarea id="content" name="content" rows="8" required
                style="
                    width:100%; 
                    padding:10px; 
                    background:#18181b; 
                    border:1px solid #3f3f46; 
                    color:#e4e4e7; 
                    border-radius:6px;
                ">{{ old('content', $post->content) }}</textarea>
        </div>

        {{-- Tombol --}}
        <a href="{{ route('posts.index') }}" 
            style="
                padding:8px 14px; 
                background:#6b7280; 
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
            Batal
        </a>

        <button type="submit" 
            style="
                padding:8px 14px; 
                background:#b91c1c; 
                color:white; 
                font-weight:bold;
                border:none; 
                border-radius:6px; 
                cursor:pointer;
                transition:0.25s;
            "
            onmouseover="this.style.opacity='0.85'"
            onmouseout="this.style.opacity='1'">
            Perbarui Post
        </button>
    </form>
</div>
@endsection
