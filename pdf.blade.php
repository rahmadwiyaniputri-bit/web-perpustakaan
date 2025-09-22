<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pengunjung</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 20px;
            background-color: #f8fff8;
            color: #000;
            font-size: 12px; /* lebih kecil agar muat di PDF */
        }

        .kop-surat {
            text-align: center;
            margin-bottom: 15px;
        }

        .kop-surat h1 {
            font-size: 20px;
            margin: 0;
            color: #006400;
        }

        .kop-surat h2 {
            font-size: 16px;
            margin: 3px 0 0 0;
            color: #004d00;
        }

        .line {
            border-top: 2px solid #006400;
            margin: 10px 0 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed; /* agar lebar kolom seragam */
            font-size: 11px;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
            word-wrap: break-word; /* teks panjang tetap masuk */
            text-align: left;
        }

        th {
            background-color: #006400;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f0fff0;
        }

        /* Agar halaman PDF tidak terpotong aneh */
        @page {
            margin: 20px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h1>PERPUSTAKAAN UMUM</h1>
        <h2>Data Pengunjung Per Hari</h2>
        <div class="line"></div>
    </div>

    @foreach ($data->chunk(20) as $chunk)
        <table>
            <thead>
                <tr>
                    <th style="width: 12%;">Nama</th>
                    <th style="width: 12%;">Instansi</th>
                    <th style="width: 12%;">Keperluan</th>
                    <th style="width: 16%;">Email</th>
                    <th style="width: 12%;">No HP</th>
                    <th style="width: 20%;">Buku yang Dicari</th>
                    <th style="width: 14%;">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($chunk as $p)
                <tr>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->instansi }}</td>
                    <td>{{ $p->keperluan }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->buku_yang_dicari }}</td>
                    <td>{{ $p->waktu_kunjungan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Tambahkan page break kalau bukan halaman terakhir --}}
        @if (!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

</body>
</html>
