{{-- resources/views/pengunjung/scan_qr.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Pengunjung</title>

    <!-- Tambahkan library html5-qrcode -->
    <script src="https://docs.google.com/forms/d/e/1FAIpQLSeJeK_HVZrzpHALPxSe2BEuN0VlNLtRl_NtBve0dZksGPLsjw/viewform?usp=dialog"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
            text-align: center;
        }
        h2 {
            color: #2d6a4f;
        }
        #reader {
            width: 320px;
            margin: auto;
        }
        button {
            background-color: #2d6a4f;
            color: white;
            border: none;
            padding: 10px 15px;
            margin-top: 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background-color: #1b4332;
        }
    </style>
</head>
<body>
    <h2>📷 Scan QR Pengunjung</h2>
    <div id="reader"></div>
    <br>
    <button onclick="stopScan()">Stop Scan</button>

    <script>
        let html5QrCode;

        function startScan() {
            html5QrCode = new Html5Qrcode("reader");

            html5QrCode.start(
                { facingMode: "environment" }, // kamera belakang
                {
                    fps: 10, // frame per detik
                    qrbox: { width: 250, height: 250 }
                },
                onScanSuccess,
                onScanError
            ).catch(err => {
                console.error("Gagal memulai scan:", err);
            });
        }

        function stopScan() {
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    console.log("Scan dihentikan.");
                }).catch(err => {
                    console.error("Gagal menghentikan scan:", err);
                });
            }
        }

        function onScanSuccess(decodedText, decodedResult) {
            console.log(`QR Code terdeteksi: ${decodedText}`);

            // Kirim data ke backend
            fetch("{{ route('pengunjung.scan') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ kode: decodedText })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("✅ Pengunjung ditemukan: " + data.data.nama);
                } else {
                    alert("⚠ " + data.message);
                }
            })
            .catch(err => {
                console.error("Error saat kirim data:", err);
            });

            stopScan(); // stop setelah berhasil
        }

        function onScanError(errorMessage) {
            // Error scanning bisa diabaikan jika ingin terus scan
        }

        // Jalankan otomatis saat halaman dimuat
        window.onload = startScan;
    </script>
</body>
</html>
