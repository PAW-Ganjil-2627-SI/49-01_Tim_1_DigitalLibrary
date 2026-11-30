<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Digital Library</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #F7F3EE;
            color: #2C1A12;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background-color: #4A2C1D;
            color: #FFF;
            box-shadow: 0 2px 12px rgba(44, 26, 18, 0.18);
        }
        .navbar {
            max-width: 1040px;
            margin: auto;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand-icon {
            width: 36px;
            height: 36px;
            background: #7B4B31;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            color: #F3E5D8;
        }
        .brand h2 { margin: 0; font-size: 19px; letter-spacing: 0.3px; }
        .user-area { display: flex; align-items: center; gap: 14px; }
        .user-name { font-size: 14px; color: #F3E5D8; }
        .btn-logout {
            background-color: #9E332B;
            color: #FFF;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-logout:hover { background-color: #7E2620; }
        main {
            max-width: 1040px;
            width: 100%;
            margin: 34px auto;
            padding: 0 24px;
            flex: 1;
        }
        .hero {
            background: linear-gradient(135deg, #4A2C1D 0%, #6D422C 100%);
            color: #FFF;
            padding: 32px 34px;
            border-radius: 14px;
            margin-bottom: 28px;
            box-shadow: 0 8px 24px rgba(74, 44, 29, 0.16);
        }
        .hero span {
            display: inline-block;
            background: rgba(243, 229, 216, 0.18);
            color: #F3E5D8;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }
        .hero h1 { margin: 0 0 8px; font-size: 28px; }
        .hero p { margin: 0; color: #E8D9CB; font-size: 15px; max-width: 620px; line-height: 1.5; }
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #4A2C1D;
            margin: 0 0 16px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }
        .module-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #FFF;
            border: 1px solid #E6DDD3;
            border-top: 4px solid #4A2C1D;
            border-radius: 12px;
            padding: 24px;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 4px 14px rgba(74, 44, 29, 0.05);
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }
        .module-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(74, 44, 29, 0.12);
            border-top-color: #7B4B31;
        }
        .module-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #7B4B31;
            background: #EFE4D8;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 12px;
            width: fit-content;
        }
        .module-card h3 { margin: 0 0 8px; font-size: 19px; color: #4A2C1D; }
        .module-card p { margin: 0 0 18px; font-size: 14px; color: #6E584B; line-height: 1.5; }
        .module-link { font-size: 13px; font-weight: 700; color: #4A2C1D; }
        .quick-links {
            margin-top: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }
        .quick-links span { font-size: 13px; font-weight: 600; color: #6E584B; }
        .quick-pill {
            padding: 7px 14px;
            background: #EFE4D8;
            color: #4A2C1D;
            text-decoration: none;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }
        .quick-pill:hover { background: #4A2C1D; color: #FFF; }
        footer {
            text-align: center;
            padding: 20px;
            font-size: 13px;
            color: #8A7466;
        }
        @media (max-width: 680px) {
            .menu-grid { grid-template-columns: 1fr; }
            .navbar { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<header>
    <div class="navbar">
        <div class="brand">
            <div class="brand-icon">DL</div>
            <h2>Digital Library</h2>
        </div>
        <div class="user-area">
            <span class="user-name">Halo, <strong>{{ auth()->user()->name }}</strong></span>
            <form action="/logout" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>
</header>

<main>
    <section class="hero">
        <span>SISTEM MANAJEMEN PERPUSTAKAAN DIGITAL</span>
        <h1>Selamat Datang, {{ auth()->user()->name }}</h1>
        <p>Pilih modul di bawah ini untuk mengelola data penerbit, keanggotaan, katalog buku, dan laporan pengaduan perpustakaan.</p>
    </section>

    <h2 class="section-title">Menu Modul Utama</h2>

    <div class="menu-grid">
        <a href="/penerbit" class="module-card">
            <div>
                <span class="module-tag">Modul Aldo</span>
                <h3>Penerbit &amp; Supplier</h3>
                <p>Kelola daftar mitra penerbit buku, kategori, kontak sales, wilayah, dan alamat perusahaan.</p>
            </div>
            <span class="module-link">Buka Modul Penerbit &rarr;</span>
        </a>

        <a href="/anggota" class="module-card">
            <div>
                <span class="module-tag">Modul Ayesha</span>
                <h3>Anggota &amp; Kartu</h3>
                <p>Kelola profil anggota perpustakaan, tipe keanggotaan, pembuatan nomor kartu, dan cetak ID Card.</p>
            </div>
            <span class="module-link">Buka Modul Anggota &rarr;</span>
        </a>

        <a href="/buku" class="module-card">
            <div>
                <span class="module-tag">Modul Nauval</span>
                <h3>Katalog Buku</h3>
                <p>Tambahkan, ubah, dan kelola koleksi katalog buku perpustakaan beserta ISBN dan kategorinya.</p>
            </div>
            <span class="module-link">Buka Modul Buku &rarr;</span>
        </a>

        <a href="/pengaduan" class="module-card">
            <div>
                <span class="module-tag">Modul Bagas</span>
                <h3>Pengaduan Supplier &amp; Buku</h3>
                <p>Catat dan pantau laporan kendala pengiriman, kerusakan fisik buku, atau kesalahan jumlah pesanan.</p>
            </div>
            <span class="module-link">Buka Modul Pengaduan &rarr;</span>
        </a>
    </div>

    <div class="quick-links">
        <span>Akses Cepat:</span>
        <a href="/kartu" class="quick-pill">Nomor Kartu &amp; ID Card</a>
        <a href="/mahasiswa" class="quick-pill">Data Mahasiswa</a>
    </div>
</main>

<footer>
    &copy; {{ date('Y') }} Kelompok 2 &mdash; Sistem Manajemen Perpustakaan Digital
</footer>

</body>
</html>