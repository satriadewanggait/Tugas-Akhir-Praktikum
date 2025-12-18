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
        padding: 45px;
        border-radius: 18px;
        background: rgba(40, 0, 0, 0.55);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 50, 50, 0.4);

        /* no neon */
        box-shadow: none !important;
    }

    .cyber-title {
        font-size: 38px;
        font-weight: 900;
        text-transform: uppercase;

        background: linear-gradient(90deg, #ff3333, #990000);
        -webkit-background-clip: text;
        color: transparent;

        border-bottom: 3px solid #660000;
        display: inline-block;
        padding-bottom: 8px;
        margin-bottom: 25px;

        /* remove glow */
        text-shadow: none !important;
    }

    .cyber-list {
        font-size: 20px;
        color: #ffdddd;
        line-height: 1.8;
        list-style: none;
        padding-left: 0;
    }

    .cyber-label {
        color: #ff5555;
        font-weight: bold;
    }

    .cyber-link {
        color: #ff4444;
        text-decoration: underline;

        /* no neon */
        text-shadow: none !important;
    }

</style>

<div class="cyber-box">

    <h1 class="cyber-title">Contact</h1>

    <ul class="cyber-list">
        <li><span class="cyber-label">Nama:</span> Satria Catur Dewangga </li>
        <li><span class="cyber-label">NIM:</span> G.211.23.0029</li>
        <li>
            <span class="cyber-label">Email:</span>
            <a class="cyber-link" href="mailto:satria@gmail.com">
                satria@gmail.com
            </a>
        </li>
        <li>
            <span class="cyber-label">WhatsApp:</span>
            <a class="cyber-link" href="https://wa.me/628xxxxxxxxxx" target="_blank">
                08xx-xxxx-xxxx
            </a>
        </li>
    </ul>

</div>

@endsection
