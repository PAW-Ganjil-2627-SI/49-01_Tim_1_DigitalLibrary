<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penerbit - Digital Library</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #F7F3EE;
            color: #2C1A12;
        }
        header { background-color: #4A2C1D; color: #FFF; }
        .navbar {
            max-width: 760px;
            margin: auto;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 { margin: 0; font-size: 20px; }
        .navbar a { color: #F3E5D8; text-decoration: none; font-size: 14px; font-weight: 600; }
        .container { max-width: 760px; margin: 36px auto; padding: 0 24px; }
        .card {
            background: #FFF;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #E6DDD3;
            box-shadow: 0 4px 16px rgba(74, 44, 29, 0.06);
        }
        .card h1 { margin: 0 0 6px; font-size: 22px; color: #4A2C1D; }
        .card p { margin: 0 0 24px; color: #6E584B; font-size: 14px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #4A2C1D; }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #D5C7B8;
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
            background-color: #FCF9F6;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #7B4B31;
            box-shadow: 0 0 0 3px rgba(123, 75, 49, 0.15);
            background-color: #FFF;
        }
        .actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px; }
        .btn {
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-simpan { background-color: #4A2C1D; color: #FFF; }
        .btn-simpan:hover { background-color: #361E13; }
        .btn-batal { background-color: #E6DDD3; color: #4A2C1D; }
        .btn-batal:hover { background-color: #D6C7B7; }
        @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<header>
    <div class="navbar">
        <h2>Digital Library</h2>
        <a href="/penerbit">&larr; Kembali ke Daftar</a>
    </div>
</header>

<div class="container">
    <div class="card">
        <h1>Edit Data Penerbit</h1>
        <p>Perbarui data penerbit <strong>{{ $penerbit->nama_perusahaan }}</strong>.</p>

        <form action="/penerbit/{{ $penerbit->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" value="{{ $penerbit->nama_perusahaan }}" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" value="{{ $penerbit->kategori }}" required>
                </div>
                <div class="form-group">
                    <label>Kontak Sales</label>
                    <input type="text" name="kontak_sales" value="{{ $penerbit->kontak_sales }}" required>
                </div>
                <div class="form-group">
                    <label>Wilayah</label>
                    <input type="text" name="wilayah" value="{{ $penerbit->wilayah }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" rows="4" required>{{ $penerbit->alamat }}</textarea>
            </div>

            <div class="actions">
                <a href="/penerbit" class="btn btn-batal">Batal</a>
                <button type="submit" class="btn btn-simpan">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>