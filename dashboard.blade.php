@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #0f3d0f;
        color: #e0ffe0;
        font-family: 'Segoe UI', sans-serif;
    }

    .dashboard-container {
        background: linear-gradient(145deg, #145214, #0c2e0c);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 25px #2aff2a;
        text-align: center;
        animation: glow 3s infinite ease-in-out;
        position: relative;
    }

    h2 {
        color: #90ee90;
        font-size: 2rem;
        text-shadow: 0 0 10px #00ff00, 0 0 20px #00ff00;
    }

    p {
        font-size: 1.2rem;
        margin: 10px 0;
    }

    a {
        display: inline-block;
        margin: 10px;
        padding: 10px 20px;
        color: #fff;
        background-color: #1e7a1e;
        text-decoration: none;
        border-radius: 8px;
        transition: 0.3s ease;
        box-shadow: 0 0 15px #00ff00;
    }

    a:hover {
        background-color: #28a745;
        box-shadow: 0 0 30px #00ff00, 0 0 20px #00ff00;
        transform: scale(1.05);
    }

    .logout-button {
        position: absolute;
        top: 15px;
        right: 15px;
        background-color: #8b0000;
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        box-shadow: 0 0 10px #ff4444;
        transition: 0.3s ease;
    }

    .logout-button:hover {
        background-color: #cc0000;
        box-shadow: 0 0 20px #ff4444;
    }

    @keyframes glow {
        0% { box-shadow: 0 0 10px #2aff2a; }
        50% { box-shadow: 0 0 25px #2aff2a, 0 0 50px #00ff00; }
        100% { box-shadow: 0 0 10px #2aff2a; }
    }
</style>

<div class="dashboard-container">
    <!-- Tombol Logout -->
    <a href="{{ route('logout') }}" 
       class="logout-button"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        🔒 Logout
    </a>

    <!-- Form Logout -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <h2>Dashboard</h2>
    <p><strong>Total Pengunjung:</strong> {{ $totalPengunjung }}</p>
    <p><strong>Hari Ini:</strong> {{ $hariIni }}</p>
    <a href="{{ route('pengunjung.index') }}">📋 Lihat Data Pengunjung</a>
    <a href="{{ route('pengunjung.cetakPdf') }}">📄 Cetak PDF</a>
    <a href="{{ route('pengunjung.grafik') }}">📈 Lihat Grafik</a>
</div>
@endsection
