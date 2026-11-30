<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penerbit - Digital Library</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #F7F3EE;
            color: #2C1A12;
        }
        header {
            background-color: #4A2C1D;
            color: #FFF;
            box-shadow: 0 2px 10px rgba(44, 26, 18, 0.15);
        }
        .navbar {
            max-width: 1120px;
            margin: auto;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 { margin: 0; font-size: 20px; }
        .navbar a {
            color: #F3E5D8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 8px 14px;
            border: 1px solid rgba(243, 229, 216, 0.4);
            border-radius: 6px;
            transition: 0.2s;
        }
        .navbar a:hover { background-color: #361E13; color: #FFF; }
        main { max-width: 1120px; margin: 32px auto; padding: 0 24px; }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }
        .top-bar h1 { margin: 0; font-size: 26px; color: #4A2C1D; }
        .top-bar p { margin: 4px 0 0; color: #6E584B; font-size: 14px; }
        .btn-tambah {
            padding: 11px 18px;
            background-color: #4A2C1D;
            color: #FFF;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.2s;
        }
        .btn-tambah:hover { background-color: #361E13; }
        .stats-bar {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #FFF;
            border: 1px solid #E6DDD3;
            border-left: 4px solid #7B4B31;
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #6E584B;
        }
        .stats-bar strong { font-size: 20px; color: #4A2C1D; }
        .alert-success {
            background-color: #E8F3EA;
            color: #255C34;
            border-left: 4px solid #2E7D32;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .card {
            background: #FFF;
            border-radius: 12px;
            border: 1px solid #E6DDD3;
            box-shadow: 0 4px 16px rgba(74, 44, 29, 0.06);
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #EFE7DE;
            font-size: 14px;
        }
        th {
            background-color: #4A2C1D;
            color: #FFF;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        tbody tr:hover { background-color: #FAF6F1; }
        tbody tr:last-child td { border-bottom: none; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background-color: #EFE4D8;
            color: #4A2C1D;
        }
        .aksi { display: flex; gap: 8px; align-items: center; }
        .btn-edit {
            padding: 6px 12px;
            background-color: #C98A2C;
            color: #FFF;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-edit:hover { background-color: #AE741F; }
        .btn-hapus {
            padding: 6px 12px;
            background-color: #9E332B;
            color: #FFF;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-hapus:hover { background-color: #7E2620; }
        .empty { text-align: center; padding: 36px; color: #8A7466; }
    </style>
</head>
<body>

<header>
    <div class="navbar">
        <h2>Digital Library</h2>
        <a href="/dashboard">&larr; Kembali ke Dashboard</a>
    </div>
</header>

<main>
    <div class="top-bar">
        <div>
            <h1>Data Penerbit &amp; Supplier</h1>
            <p>Kelola daftar mitra penerbit buku dan informasi kontak sales.</p>
        </div>
        <a href="/penerbit/tambah" class="btn-tambah">+ Tambah Penerbit</a>
    </div>

    <div class="stats-bar">
        <strong>{{ $penerbits->count() }}</strong>
        <span>Total Penerbit Terdaftar</span>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Perusahaan</th>
                    <th>Kategori</th>
                    <th>Kontak Sales</th>
                    <th>Wilayah</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if ($penerbits->isEmpty())
                    <tr>
                        <td colspan="7" class="empty">Belum ada data penerbit. Klik <b>+ Tambah Penerbit</b> untuk mulai menambahkan.</td>
                    </tr>
                @else
                    @foreach ($penerbits as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $d->nama_perusahaan }}</strong></td>
                            <td><span class="badge">{{ $d->kategori }}</span></td>
                            <td>{{ $d->kontak_sales }}</td>
                            <td>{{ $d->wilayah }}</td>
                            <td>{{ $d->alamat }}</td>
                            <td>
                                <div class="aksi">
                                    <a href="/penerbit/{{ $d->id }}/edit" class="btn-edit">Edit</a>
                                    <form action="/penerbit/{{ $d->id }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus penerbit ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</main>

</body>
</html>