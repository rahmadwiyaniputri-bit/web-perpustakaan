@extends('layouts.app')

@section('content')
<h2>Form Pengisian Pengunjung</h2>
<form action="{{ route('qr.store') }}" method="POST">
    @csrf
    <label>Nama:</label>
    <input type="text" name="nama" required><br>

    <label>Instansi:</label>
    <input type="text" name="instansi"><br>

    <label>Keperluan:</label>
    <input type="text" name="keperluan" required><br>

    <button type="submit">Kirim</button>
</form>
@endsection