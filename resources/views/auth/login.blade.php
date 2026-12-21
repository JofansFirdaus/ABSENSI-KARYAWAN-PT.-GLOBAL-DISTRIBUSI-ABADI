<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PT Global Distribusi Abadi</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f3f5fb;
            color: #1d2b45;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .card {
            width: min(420px, 100%);
            padding: 32px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 20px 60px rgba(29,43,69,.12);
        }
        h1 { margin: 0 0 8px; font-size: 28px; }
        p { margin: 0 0 24px; color: #78859d; }
        label { display: block; margin: 16px 0 7px; font-weight: 700; }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dce2ec;
            border-radius: 10px;
            font: inherit;
        }
        input:focus { outline: 3px solid rgba(83,104,232,.18); border-color: #5368e8; }
        .remember { display: flex; align-items: center; gap: 8px; margin-top: 18px; }
        .error { margin: 12px 0 0; padding: 10px 12px; border-radius: 8px; background: #fff0f0; color: #b42318; }
        button {
            width: 100%;
            margin-top: 24px;
            padding: 12px;
            border: 0;
            border-radius: 10px;
            background: #5368e8;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Login</h1>
        <p>PT Global Distribusi Abadi</p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="login">Username atau email</label>
            <input id="login" name="login" type="text" value="{{ old('login') }}" autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <label class="remember">
                <input name="remember" type="checkbox" value="1">
                Ingat saya di perangkat ini
            </label>

            @error('login')
                <div class="error" role="alert">{{ $message }}</div>
            @enderror

            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
