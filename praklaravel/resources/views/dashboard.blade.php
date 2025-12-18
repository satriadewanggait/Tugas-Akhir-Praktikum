@extends('layouts.app')

@section('content')
<style>
/* ======== GLOBAL DASHBOARD CYBERPUNK STYLE ======== */
.dashboard-wrapper {
    background: linear-gradient(135deg, #05080f, #0d1220);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 18px rgba(0, 255, 255, 0.15);
    border: 1px solid rgba(0, 255, 255, 0.2);
}

/* Title */
.dashboard-title {
    font-size: 2rem;
    font-weight: bold;
    color: #00eaff;
    text-shadow: 0 0 10px #00eaff;
}

/* Paragraph */
.dashboard-text {
    color: #a3dfff;
}

/* ======== CARD CYBERPUNK ======== */
.cyber-card {
    background: rgba(10, 20, 30, 0.8);
    padding: 20px;
    border-radius: 10px;
    border: 1px solid rgba(0, 255, 255, 0.3);
    box-shadow: 0 0 10px rgba(0, 255, 255, 0.12);
    backdrop-filter: blur(6px);
    transition: 0.25s ease-in-out;
}

.cyber-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 0 18px rgba(0, 255, 255, 0.3);
}

/* Card titles */
.cyber-title {
    font-size: 1.3em;
    font-weight: bold;
    margin-bottom: 12px;
    color: #00ffe1;
    text-shadow: 0 0 8px #00ffe1;
}

/* Card links */
.cyber-link {
    color: #00eaff !important;
    text-decoration: none;
    font-weight: bold;
    text-shadow: 0 0 6px #00f6ff;
    transition: 0.25s;
}

.cyber-link:hover {
    color: #ffffff !important;
    text-shadow: 0 0 12px #00fff7;
}

/* Card text */
.cyber-desc {
    color: #b6f8ff;
}

/* Role text colors */
.role-admin {
    color: #ff4d6d;
    text-shadow: 0 0 6px #ff4d6d;
}

.role-user {
    color: #4dd0ff;
    text-shadow: 0 0 6px #4dd0ff;
}

/* Footnote */
.cyber-note {
    margin-top: 10px;
    font-size: 0.85em;
    color: #8abbd1;
}

/* Grid */
.cyber-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 22px;
}
</style>

<div class="py-12">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

    <div class="dashboard-wrapper">

        <h1 class="dashboard-title">
            Selamat Datang, {{ Auth::user()->name }}!
        </h1>

        <p class="dashboard-text" style="margin-bottom: 20px;">
            Anda berhasil login. Berikut akses cepat ke fitur utama:
        </p>

        <div class="cyber-grid">

            {{-- ================= KARTU 1 ================= --}}
            <div class="cyber-card">
                <h2 class="cyber-title">Status Akun Anda</h2>

                <p class="cyber-desc">
                    Role Anda saat ini adalah:
                    @if (Auth::user()->is_admin)
                        <strong class="role-admin">ADMIN (Akses Penuh)</strong>
                    @else
                        <strong class="role-user">USER BIASA</strong>
                    @endif
                </p>

                <p class="cyber-note">
                    *Admin dapat mengedit/menghapus semua Post. User hanya Post miliknya sendiri.
                </p>
            </div>

            {{-- ================= KARTU 2 ================= --}}
            <div class="cyber-card">
                <h2 class="cyber-title">Akses Post Blog</h2>

                <p class="cyber-desc">
                    Kelola semua post Anda sesuai dengan Policy sistem.
                </p>

                <p style="margin-top: 12px;">
                    <a href="{{ route('posts.index') }}" class="cyber-link">Lihat Daftar Post →</a>
                </p>
            </div>

            {{-- ================= KARTU 3 ================= --}}
            <div class="cyber-card">
                <h2 class="cyber-title">Manajemen Mahasiswa</h2>

                <p class="cyber-desc">
                    CRUD (Create, Read, Update, Delete) data Mahasiswa.
                </p>

                <p style="margin-top: 12px;">
                    <a href="{{ route('mahasiswas.index') }}" class="cyber-link">Kelola Data Mahasiswa →</a>
                </p>
            </div>

        </div>
    </div>
</div>
</div>

@endsection
