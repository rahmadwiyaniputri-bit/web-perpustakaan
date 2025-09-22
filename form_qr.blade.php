@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Form Kehadiran</h2>
    <form method="POST" action="{{ route('pengunjung.update', $pengunjung->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $pengunjung->nama }}">
        </div>
        <div class="mb-3">
            <label>Instansi</label>
            <input type="text" name="instansi" class="form-control" value="{{ $pengunjung->instansi }}">
        </div>
        <div class="mb-3">
            <label>Keperluan</label>
            <input type="text" name="keperluan" class="form-control" value="{{ $pengunjung->keperluan }}">
        </div>
        <button type="submit" class="btn btn-success">Simpan Kehadiran</button>
    </form>
</div>
@endsection
