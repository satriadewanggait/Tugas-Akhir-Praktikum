@extends('layouts.app')

@section('content')

<style>
    body {
        background: linear-gradient(180deg, #1a0000, #000000) !important;
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    .cyber-box {
        max-width: 800px;
        margin: 70px auto;
        padding: 50px;
        border-radius: 18px;
        background: rgba(40, 0, 0, 0.55);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 50, 50, 0.4);

        /* tanpa neon */
        box-shadow: none !important;
    }

    .cyber-title {
        font-size: 40px;
        font-weight: 900;
        text-transform: uppercase;

        background: linear-gradient(90deg, #ff3333, #990000);
        -webkit-background-clip: text;
        color: transparent;

        border-bottom: 3px solid #660000;
        display: inline-block;
        padding-bottom: 8px;
        margin-bottom: 30px;

        /* hilangkan glow */
        text-shadow: none !important;
    }

    .cyber-text {
        font-size: 20px;
        line-height: 1.8;
        color: #ffdddd;
    }

    .cyber-label {
        color: #ff5555;
        font-weight: bold;
    }
</style>

<div class="cyber-box">

    <h1 class="cyber-title">Tentang Saya</h1>

    <div class="cyber-text">
        <p><span class="cyber-label">Nama:</span> Satria Catur Dewangga </p>
        <p><span class="cyber-label">NIM:</span> G.211.23.0029</p>
    </div>

</div>

@endsection
