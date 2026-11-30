<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Digital Library</title>
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; background: #F7F3EE; color: #2C1A12; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card { background: #FFF; padding: 32px; border-radius: 12px; border: 1px solid #E6DDD3; box-shadow: 0 6px 20px rgba(74, 44, 29, 0.1); width: 380px; }
        h2 { text-align: center; margin: 0 0 6px; color: #4A2C1D; }
        .sub { text-align: center; font-size: 13px; color: #6E584B; margin-bottom: 20px; }
        label { font-size: 13px; font-weight: 600; color: #4A2C1D; }
        input, select { width: 100%; padding: 10px 12px; margin: 6px 0 14px; border: 1px solid #D5C7B8; border-radius: 6px; box-sizing: border-box; background: #FCF9F6; font: inherit; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #7B4B31; background: #FFF; }
        button { width: 100%; padding: 11px; background: #4A2C1D; color: #FFF; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 14px; }
        button:hover { background: #361E13; }
        .alert-error { background: #FCE8E6; color: #9E332B; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
        .link { text-align: center; margin-top: 16px; font-size: 14px; }
        .link a { color: #7B4B31; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2>Daftar Akun</h2>
    <p class="sub">Pilih peran akun (Admin / User)</p>

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>- {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>

        <label>Daftar Sebagai</label>
        <select name="role" required>
            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User (Hanya Lihat Data)</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Tambah, Edit, Hapus Data)</option>
        </select>

        <label>Password (minimal 6 karakter)</label>
        <input type="password" name="password" placeholder="Minimal 6 karakter" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" placeholder="Ulangi password" required>

        <button type="submit">Daftar</button>
    </form>

    <div class="link">
        Sudah punya akun? <a href="/login">Login di sini</a>
    </div>
</div>
</body>
</html>