@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #0b3d0b; /* Hijau gelap */
        color: #e0ffe0; /* Hijau muda untuk teks */
        font-family: Arial, sans-serif;
    }

    .container {
        background-color: rgba(0, 64, 0, 0.9);
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 0px 20px rgba(0, 255, 128, 0.8);
    }

    h2 {
        color: #00ff80;
        text-shadow: 0px 0px 10px #00ff80;
    }

    strong {
        color: #00ff80;
    }

    img {
        border: 3px solid #00ff80;
        border-radius: 10px;
        box-shadow: 0px 0px 20px #00ff80;
        margin-top: 10px;
    }

    .btn-primary {
        background-color: #006644;
        border-color: #00ff80;
        color: white;
        box-shadow: 0px 0px 10px #00ff80;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #00995c;
        box-shadow: 0px 0px 20px #00ff80;
    }
</style>

<div class="container mt-4">
    <h2>Detail Pengunjung</h2>

    <p><strong>Nama:</strong> {{ $pengunjung->nama }}</p>
    <p><strong>Instansi:</strong> {{ $pengunjung->instansi }}</p>
    <p><strong>Keperluan:</strong> {{ $pengunjung->keperluan }}</p>
    <p><strong>Email:</strong> {{ $pengunjung->email }}</p>
    <p><strong>No HP:</strong> {{ $pengunjung->no_hp }}</p>
    <p><strong>Buku yang Dicari:</strong> {{ $pengunjung->buku_yang_dicari }}</p>

    @if($pengunjung->qr_code_path)
        <p><strong>QR Code:</strong></p>
        <img src="{{ asset($pengunjung->qr_code_path) }}" alt="QR Code">
    @endif

    <a href="{{ route('pengunjung.index') }}" class="btn btn-primary mt-3">Kembali</a>
</div>
@endsection
