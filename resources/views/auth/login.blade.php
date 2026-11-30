<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Digital Library</title>
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; background: #F7F3EE; color: #2C1A12; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #FFF; padding: 32px; border-radius: 12px; border: 1px solid #E6DDD3; box-shadow: 0 6px 20px rgba(74, 44, 29, 0.1); width: 360px; }
        h2 { text-align: center; margin: 0 0 6px; color: #4A2C1D; }
        .sub { text-align: center; font-size: 13px; color: #6E584B; margin-bottom: 20px; }
        label { font-size: 13px; font-weight: 600; color: #4A2C1D; }
        input { width: 100%; padding: 10px 12px; margin: 6px 0 14px; border: 1px solid #D5C7B8; border-radius: 6px; box-sizing: border-box; background: #FCF9F6; }
        input:focus { outline: none; border-color: #7B4B31; background: #FFF; }
        button { width: 100%; padding: 11px; background: #4A2C1D; color: #FFF; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 14px; }
        button:hover { background: #361E13; }
        .alert-success { background: #E8F3EA; color: #255C34; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
        .alert-error { background: #FCE8E6; color: #9E332B; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
        .link { text-align: center; margin-top: 16px; font-size: 14px; }
        .link a { color: #7B4B31; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2>Login Perpustakaan</h2>
    <p class="sub">Masuk sebagai Admin atau User</p>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="/login" method="POST">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit">Masuk</button>
    </form>

    <div class="link">
        Belum punya akun? <a href="/register">Daftar di sini</a>
    </div>
</div>
</body>
</html>