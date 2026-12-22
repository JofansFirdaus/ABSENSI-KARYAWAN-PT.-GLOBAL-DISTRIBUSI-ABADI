<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#5368e8">
    <title>Absensi GDA | PT Global Distribusi Abadi</title>
    <style>
        * { box-sizing: border-box; }
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            overflow: hidden;
            background: #f4f6fb;
        }
        .apps-script-frame {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            background: #f4f6fb;
        }
    </style>
</head>
<body>
    <iframe
        class="apps-script-frame"
        src="{{ config('apps_script.url') }}"
        title="Absensi GDA"
        allow="camera *; geolocation *"
        referrerpolicy="strict-origin-when-cross-origin"
    ></iframe>
</body>
</html>
