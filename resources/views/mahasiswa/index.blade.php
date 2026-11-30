<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa | Perpustakaan Digital</title>
    <style>
        :root {
            color-scheme: light;
            font-family: "Segoe UI", Tahoma, sans-serif;
            color: #2C1A12;
            background: #F7F3EE;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        header {
            padding: 24px max(24px, calc((100% - 1080px) / 2));
            background: #4A2C1D;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        header p { margin: 0 0 6px; color: #F3E5D8; font-size: 12px; font-weight: 700; letter-spacing: 0.5px; }
        h1 { margin: 0; font-size: 25px; font-weight: 650; }
        .btn-back {
            color: #F3E5D8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 8px 14px;
            border: 1px solid rgba(243, 229, 216, 0.45);
            border-radius: 6px;
            transition: 0.2s;
        }
        .btn-back:hover { background: #361E13; color: #fff; }
        main { width: min(1080px, calc(100% - 40px)); margin: 36px auto; }
        .summary {
            display: inline-flex;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 20px;
            padding: 12px 18px;
            background: #fff;
            border: 1px solid #E6DDD3;
            border-left: 4px solid #7B4B31;
            border-radius: 8px;
        }
        .summary strong { font-size: 22px; color: #4A2C1D; }
        .summary span { color: #6E584B; font-size: 14px; }
        .table-wrap {
            overflow-x: auto;
            border: 1px solid #E6DDD3;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 4px 14px rgba(74, 44, 29, 0.05);
        }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 14px 16px; border-bottom: 1px solid #EFE7DE; font-size: 14px; white-space: nowrap; }
        th { background: #4A2C1D; color: #fff; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; }
        tbody tr:hover { background: #FAF6F1; }
        tbody tr:last-child td { border-bottom: 0; }
        .empty { padding: 48px 20px; color: #8A7466; text-align: center; }
        footer { margin-top: 20px; color: #8A7466; font-size: 12px; }
        @media (max-width: 600px) {
            header { padding: 24px 20px; }
            main { margin-top: 26px; }
        }
    </style>
</head>
<body>
    <header>
        <div>
            <p>ADMINISTRASI AKADEMIK</p>
            <h1>Data Mahasiswa</h1>
        </div>
        <a href="/dashboard" class="btn-back">&larr; Kembali ke Dashboard</a>
    </header>
    <main>
        <div class="summary">
            <strong>{{ $mahasiswa->count() }}</strong>
            <span>mahasiswa terdaftar</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswa as $item)
                        <tr>
                            <td><strong>{{ $item->nim }}</strong></td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->prodi }}</td>
                            <td>{{ $item->email }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">Belum ada data mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <footer>Menampilkan data mahasiswa yang tersimpan.</footer>
    </main>
</body>
</html>