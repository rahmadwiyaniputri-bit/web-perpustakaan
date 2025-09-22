@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #0a2e0a; /* Hijau gelap latar belakang */
        color: #e0ffe0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h2 {
        color: #90ee90;
        text-align: center;
        text-shadow: 0 0 15px #00ff00; /* Efek cahaya */
        margin-bottom: 30px;
    }

    form {
        background-color: #143d14;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0, 255, 0, 0.3);
        max-width: 500px;
        margin: auto;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #b2ffb2;
        font-weight: bold;
        text-shadow: 0 0 5px #00cc00;
    }

    input[type="text"],
    input[type="email"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #00cc00;
        border-radius: 8px;
        background-color: #0f2f0f;
        color: #eaffea;
        box-shadow: 0 0 10px #007700;
    }

    button[type="submit"] {
        background-color: #00cc66;
        color: #fff;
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
        background-color: #00e673;
        box-shadow: 0 0 25px #00ff99, 0 0 40px #00ff99;
    }
</style>

<h2>✨ Tambah Data Pengunjung ✨</h2>
<form action="{{ route('pengunjung.store') }}" method="POST">
    @csrf

    <label>Nama:</label>
    <input type="text" name="nama" required>

    <label>Instansi:</label>
    <input type="text" name="instansi">

    <label>Keperluan:</label>
    <input type="text" name="keperluan">

    <label>Email:</label>
    <input type="email" name="email">

    <label>No HP:</label>
    <input type="text" name="no_hp">

    <label>Buku yang Dicari:</label>
    <input type="text" name="buku_yang_dicari">

    <button type="submit">Simpan</button>
</form>
@endsection
