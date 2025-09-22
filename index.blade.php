@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #0b2e13; /* Hijau tua background */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #eaffea;
    }

    h2 {
        text-align: center;
        color: #a0f0a0;
        text-shadow: 0 0 12px #00ff88;
        margin-bottom: 20px;
    }

    a {
        color: #00ff88;
        text-decoration: none;
        font-weight: bold;
        text-shadow: 0 0 5px #00cc66;
        transition: color 0.3s ease;
    }

    a:hover {
        color: #00ffcc;
    }

    .btn-tambah,
    .btn-scan {
        display: inline-block;
        margin-bottom: 20px;
        background-color: #004d33;
        color: white !important;
        padding: 10px 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px #00ff88;
        transition: background-color 0.3s ease;
    }

    .btn-tambah:hover,
    .btn-scan:hover {
        background-color: #007a4d;
        box-shadow: 0 0 15px #00ff99, 0 0 25px #00ffcc;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #124022;
        box-shadow: 0 0 20px rgba(0, 255, 150, 0.2);
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #00cc66;
    }

    th {
        background-color: #006644;
        color: #e0ffe0;
        text-shadow: 0 0 5px #00ff88;
    }

    td {
        color: #ccffcc;
    }

    button {
        background-color: #00cc66;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        box-shadow: 0 0 10px #00ff88;
    }

    button:hover {
        background-color: #00e67a;
        box-shadow: 0 0 15px #00ff99, 0 0 25px #00ffcc;
    }

    /* Custom Pagination */
    .pagination {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .pagination .page-link {
        background-color: #004d33;
        color: #e0ffe0;
        border: none;
        padding: 8px 14px;
        border-radius: 6px;
        text-shadow: 0 0 4px #00ff88;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .pagination .page-link:hover {
        background-color: #007a4d;
        color: #fff;
        box-shadow: 0 0 10px #00ff99;
    }

    .pagination .active .page-link {
        background-color: #00cc66;
        color: #fff !important;
        box-shadow: 0 0 12px #00ff99;
    }
</style>

<h2>📋 Daftar Pengunjung</h2>

<div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <a class="btn-tambah" href="{{ route('pengunjung.create') }}">+ Tambah Pengunjung</a>
    <a class="btn-scan" href="{{ route('pengunjung.scan') }}">📷 Scan QR</a>
</div>

<table>
    <tr>
        <th>Nama</th>
        <th>Instansi</th>
        <th>Keperluan</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Buku yang Dicari</th>
        <th>Waktu</th>
        <th>Aksi</th>
    </tr>

    @foreach ($pengunjungs as $p)
        <tr>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->instansi }}</td>
            <td>{{ $p->keperluan }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->no_hp }}</td>
            <td>{{ $p->buku_yang_dicari }}</td>
            <td>{{ $p->waktu_kunjungan }}</td>
            <td>
                <a href="{{ route('pengunjung.edit', $p->id) }}">Edit</a> |
                <form action="{{ route('pengunjung.destroy', $p->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

<div class="pagination">
    {{ $pengunjungs->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>
@endsection
