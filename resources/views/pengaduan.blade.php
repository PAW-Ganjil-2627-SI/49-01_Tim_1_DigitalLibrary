<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan - Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F7F3EE !important;
            color: #2C1A12;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .topbar {
            background-color: #4A2C1D;
            color: #FFF;
            padding: 16px 0;
            box-shadow: 0 2px 10px rgba(44, 26, 18, 0.15);
        }
        .btn-back-nav {
            color: #F3E5D8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 7px 14px;
            border: 1px solid rgba(243, 229, 216, 0.45);
            border-radius: 6px;
        }
        .btn-back-nav:hover { background-color: #361E13; color: #FFF; }
        .card {
            border: 1px solid #E6DDD3;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(74, 44, 29, 0.06);
        }
        .card-header-brown {
            background-color: #4A2C1D;
            color: #FFF;
            padding: 14px 20px;
        }
        .card-header-darkbrown {
            background-color: #361E13;
            color: #FFF;
            padding: 14px 20px;
        }
        .form-label { font-weight: 600; color: #4A2C1D; font-size: 14px; }
        .form-control, .form-select {
            border-color: #D5C7B8;
            background-color: #FCF9F6;
        }
        .form-control:focus, .form-select:focus {
            border-color: #7B4B31;
            box-shadow: 0 0 0 0.2rem rgba(123, 75, 49, 0.2);
            background-color: #FFF;
        }
        .btn-brown {
            background-color: #4A2C1D;
            color: #FFF;
            border: none;
            font-weight: 600;
        }
        .btn-brown:hover { background-color: #361E13; color: #FFF; }
        .btn-cream {
            background-color: #E6DDD3;
            color: #4A2C1D;
            border: none;
            font-weight: 600;
        }
        .btn-cream:hover { background-color: #D6C7B7; color: #2C1A12; }
        .table thead th {
            background-color: #EFE4D8;
            color: #4A2C1D;
            border-color: #E6DDD3;
        }
        .badge-status {
            background-color: #F3DFC1;
            color: #6B3F12;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="topbar mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Digital Library</h5>
            <a href="{{ route('dashboard') }}" class="btn-back-nav">&larr; Kembali ke Dashboard</a>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-10">

                {{-- Form Pengaduan --}}
                <div class="card mb-4">
                    <div class="card-header-brown">
                        <h4 class="mb-0 fs-5">Form Pengaduan Supplier / Buku</h4>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form action="/pengaduan/store" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama" class="form-label">Nama Pelapor</label>
                                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Alamat Email</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori Pengaduan</label>
                                <select class="form-select" id="kategori" name="kategori" required>
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    <option value="Keterlambatan Pengiriman">Keterlambatan Pengiriman</option>
                                    <option value="Kerusakan Buku / Fisik">Kerusakan Buku / Fisik</option>
                                    <option value="Kesalahan Jumlah / Isi">Kesalahan Jumlah / Isi</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Detail / Deskripsi Pengaduan</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan detail kendala yang dialami..." required></textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-cream px-4">Reset</button>
                                <button type="submit" class="btn btn-brown px-4">Kirim Pengaduan</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Tabel Riwayat Pengaduan --}}
                <div class="card">
                    <div class="card-header-darkbrown">
                        <h5 class="mb-0 fs-6">Daftar Pengaduan Masuk</h5>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">No</th>
                                    <th>Nama Pelapor</th>
                                    <th>Email</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pengaduan as $index => $item)
                                    <tr>
                                        <td class="ps-3">{{ $index + 1 }}</td>
                                        <td><strong>{{ $item->nama }}</strong></td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->kategori }}</td>
                                        <td>{{ $item->deskripsi }}</td>
                                        <td><span class="badge-status">{{ $item->status }}</span></td>
                                        <td>{{ $item->created_at->format('d M Y, H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada pengaduan yang masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>