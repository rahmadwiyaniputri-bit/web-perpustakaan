<!DOCTYPE html>
<html>
<head>
    <title>Scan QR Pengunjung</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { text-align: center; font-family: Arial; }
        video { width: 100%; max-width: 400px; border: 2px solid #28a745; border-radius: 10px; }
    </style>
</head>
<body>
    <h1>Scan QR Code</h1>
    <video id="preview"></video>

    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
    <script>
        let scanner = new Instascan.Scanner({ video: document.getElementById('preview'), mirror: false });

        scanner.addListener('scan', function (content) {
            // Arahkan ke form pengisian Laravel sesuai hasil QR
            window.location.href = '/pengunjung/create?kode=' + encodeURIComponent(content);
        });

        Instascan.Camera.getCameras().then(function (cameras) {
            if (cameras.length > 0) {
                scanner.start(cameras[0]);
            } else {
                alert('Kamera tidak ditemukan.');
            }
        }).catch(function (e) {
            console.error(e);
        });
    </script>
</body>
</html>
