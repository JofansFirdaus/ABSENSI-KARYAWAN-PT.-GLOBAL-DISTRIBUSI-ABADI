<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#5368e8">
    <meta http-equiv="refresh" content="0;url={{ config('apps_script.url') }}">
    <title>Absensi GDA | PT Global Distribusi Abadi</title>
    <style>
        * { box-sizing: border-box; }
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            background: #f4f6fb;
            color: #1d2b45;
            font-family: Arial, sans-serif;
        }
        main {
            display: grid;
            min-height: 100%;
            place-items: center;
            padding: 24px;
        }
        .redirect-card {
            max-width: 420px;
            padding: 24px;
            border: 1px solid #e2e7f0;
            border-radius: 14px;
            background: #fff;
            text-align: center;
        }
        .redirect-card a { color: #4054cf; font-weight: 700; }
    </style>
</head>
<body>
    <main>
        <div class="redirect-card">
            <h1>Membuka Absensi GDA</h1>
            <p>Jika halaman tidak berpindah, gunakan tautan berikut.</p>
            <a href="{{ config('apps_script.url') }}">Buka Absensi GDA</a>
        </div>
    </main>
    <script>
        window.location.replace(@json(config('apps_script.url')));
    </script>
</body>
</html>
