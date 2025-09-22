<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #0b2e13, #06260f);
            color: #ccffcc;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        h1 {
            font-size: 3em;
            color: #90ee90;
            text-shadow: 0 0 25px #00ff88;
            margin-bottom: 20px;
            text-align: center;
        }

        p {
            font-size: 1.2em;
            color: #ccffcc;
            margin-bottom: 40px;
            max-width: 700px;
            text-align: center;
        }

        .buttons {
            display: flex;
            gap: 20px;
        }

        a.button {
            padding: 15px 30px;
            text-decoration: none;
            color: #0b2e13;
            font-weight: bold;
            background: #90ee90;
            border-radius: 50px;
            box-shadow: 0 0 15px #00ff88, 0 0 30px #00ff88;
            transition: 0.3s ease-in-out;
        }

        a.button:hover {
            background: #ccffcc;
            box-shadow: 0 0 20px #00ff88, 0 0 40px #00ff88;
        }

        footer {
            position: absolute;
            bottom: 10px;
            font-size: 0.8em;
            color: #99cc99;
        }
    </style>
</head>
<body>
    <h1>Selamat Datang di Perpustakaan Digital</h1>
    <p>Aplikasi ini digunakan untuk pencatatan pengunjung perpustakaan secara digital dan efisien. Silakan login atau daftar untuk melanjutkan.</p>
    <div class="buttons">
        <a href="{{ route('login') }}" class="button">Login</a>
        <a href="{{ route('register') }}" class="button">Register</a>
    </div>
    <footer>&copy; {{ date('Y') }} Perpustakaan Kota | Versi Aplikasi Digital</footer>
</body>
</html>
