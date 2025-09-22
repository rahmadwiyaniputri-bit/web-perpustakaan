@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #0b2e13; /* Hijau gelap */
        color: #e0ffe0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h2 {
        color: #a0f5a0;
        text-align: center;
        text-shadow: 0 0 15px #00ff88;
        margin-bottom: 30px;
    }

    form {
        background-color: #153d1f;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0, 255, 100, 0.3);
        max-width: 500px;
        margin: auto;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #c0ffc0;
        font-weight: bold;
        text-shadow: 0 0 5px #00cc66;
    }

    input[type="text"],
    input[type="email"],
    input[type="tel"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #00cc66;
        border-radius: 8px;
        background-color: #0f2f1a;
        color: #e0ffe0;
        box-shadow: 0 0 10px #007733;
    }

    button[type="submit"] {
        background-color: #00cc66;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        box-shadow: 0 0 15px #00ff99;
        transition: background-color 0.3s ease;
        display: block;
        margin: auto;
    }

    button[type="submit"]:hover {
        background-color: #00e67a;
        box-shadow: 0 0 25px #00ff99, 0 0 40px #00ffcc;
    }
</style>

<h2>📝 Edit Data Pengunjung</h2>
<form action="{{ route('pengunjung.update', $pengunjung->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama:</label>
    <input type="text" name="nama" value="{{ $pengunjung->nama }}" required>

    <label>Instansi:</label>
    <input type="text" name="instansi" value="{{ $pengunjung->instansi }}">

    <label>Keperluan:</label>
    <input type="text" name="keperluan" value="{{ $pengunjung->keperluan }}" required>

    <label>Email:</label>
    <input type="email" name="email" value="{{ $pengunjung->email }}">

    <label>No HP:</label>
    <input type="tel" name="no_hp" value="{{ $pengunjung->no_hp }}">

    <label>Buku yang Dicari:</label>
    <input type="text" name="buku_dicari" value="{{ $pengunjung->buku_dicari }}">

    <button type="submit">Update</button>
</form>
@endsection
