@extends('layouts.app')

@section('content')

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(180deg, #1a0000, #000000);
        font-family: 'Poppins', sans-serif;
        margin: 0;
    }

    .cyber-container {
        padding: 80px 20px;
        min-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #e6e6e6;
        text-align: center;
    }

    .glow-title {
        font-size: 75px;
        font-weight: 900;
        letter-spacing: 6px;
        text-transform: uppercase;

        /* warna merah premium tanpa neon */
        background: linear-gradient(90deg, #ff2a2a, #b30000);
        -webkit-background-clip: text;
        color: transparent;

        /* HILANGKAN NEON */
        text-shadow: none !important;
    }

    .cyber-button {
        margin-top: 40px;
        padding: 18px 42px;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #4d0000, #cc0000);
        border-radius: 14px;
        transition: 0.25s;
        border: none;

        /* HILANGKAN GLOW */
        box-shadow: none !important;
    }

    .cyber-button:hover {
        background: linear-gradient(135deg, #cc0000, #660000);
        transform: scale(1.06);

        /* tetap tanpa shadow */
        box-shadow: none !important;
    }
</style>

<div class="cyber-container">

    <h1 class="glow-title" data-aos="zoom-in">
        Rekayasa Web
    </h1>

    <a href="/dashboard" class="cyber-button" data-aos="fade-up" data-aos-delay="300">
        Mulai Sekarang
    </a>

</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
    });
</script>

@endsection
