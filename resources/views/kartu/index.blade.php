<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nomor Kartu - Digital Library</title>
    <link rel="stylesheet" href="/style.css">

    <style>
        .detail-wrapper { display: flex; gap: 25px; margin-top: 20px; }
        .card-detail {
            flex: 1; background: white; padding: 28px;
            border: 1px solid #E6DDD3;
            border-radius: 10px; box-shadow: 0 3px 12px rgba(74, 44, 29, 0.08);
        }
        .card-detail h2 { color: #4A2C1D; margin-top: 0; }
        .data { margin: 18px 0; }
        .data span { display: block; color: #6E584B; margin-bottom: 5px; }
        .nomor-kartu {
            padding: 15px; border: 1px solid #D5C7B8; background: #FCF9F6; color: #4A2C1D;
            border-radius: 6px; font-size: 22px; font-weight: bold;
        }
        @media (max-width: 700px) {
            .detail-wrapper { flex-direction: column; }
        }
    </style>
</head>

<body>

<header>
    <div class="navbar">
        <h2>Digital Library</h2>
        <nav>
            <a href="/dashboard">Dashboard</a>
            <a href="{{ route('anggota.create') }}">Tambah Anggota</a>
            <a href="{{ route('anggota.index') }}">Data Anggota</a>
            <a class="aktif" href="{{ route('kartu.index') }}">Nomor Kartu</a>
        </nav>
    </div>
</header>

<main>

    <section class="judul">
        <h1>Pengelolaan Nomor Kartu</h1>
        <p>Kelola nomor kartu dan ID Card anggota.</p>
    </section>

    @if (!$detail)

    <section class="section">
        <h2>Daftar Nomor Kartu</h2>

        <div class="table-box">
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Email</th>
                    <th>Nomor Kartu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                @forelse ($daftar as $item)
                    @php
                        $kartuItem = $kartu->get($item->id);
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $kartuItem ? $kartuItem->nomor_kartu : 'Belum ada' }}</td>
                        <td>
                            {{ $kartuItem ? 'Sudah memiliki kartu' : 'Belum memiliki kartu' }}
                        </td>
                        <td>
                            <a class="btn-kecil"
                               href="{{ route('kartu.index', ['id' => $item->id]) }}">
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada data anggota.</td>
                    </tr>
                @endforelse
            </table>
        </div>
    </section>

    @else

    @php
        $kartuTerpilih = $kartu->get($detail->id);
    @endphp

    <a class="kembali" href="{{ route('kartu.index') }}">
        ← Kembali ke Daftar
    </a>

    <div class="detail-wrapper">

        <div class="card-detail">
            <h2>Data Anggota</h2>

            <div class="data">
                <span>Nama Lengkap</span>
                <strong>{{ $detail->nama }}</strong>
            </div>

            <div class="data">
                <span>Email</span>
                <strong>{{ $detail->email }}</strong>
            </div>

            <div class="data">
                <span>Nomor Telepon</span>
                <strong>{{ $detail->nomor_telepon }}</strong>
            </div>

            <div class="data">
                <span>Alamat</span>
                <strong>{{ $detail->alamat }}</strong>
            </div>

            <div class="data">
                <span>Tipe Keanggotaan</span>
                <strong>{{ $detail->tipe_keanggotaan }}</strong>
            </div>
        </div>

        <div class="card-detail">
            <h2>Kartu Anggota</h2>

            @if ($kartuTerpilih)

                <p style="color:#255C34; font-weight:600;">Anggota sudah memiliki nomor kartu.</p>

                <div class="nomor-kartu">
                    {{ $kartuTerpilih->nomor_kartu }}
                </div>

                <form action="{{ route('kartu.hapus') }}" method="POST"
                      onsubmit="return confirm('Hapus kartu ini?')">
                    @csrf
                    @method('DELETE')

                    <input type="hidden" name="anggota_id" value="{{ $detail->id }}">

                    <button type="submit" class="btn-hapus-kecil"
                            style="width:100%; margin-top:20px;">
                        Hapus Kartu
                    </button>
                </form>

            @else

                <p>Anggota ini belum memiliki nomor kartu.</p>

                <div class="nomor-kartu">Belum ada</div>

                <form action="{{ route('kartu.buat') }}" method="POST">
                    @csrf

                    <input type="hidden" name="anggota_id" value="{{ $detail->id }}">

                    <button type="submit" class="btn-buat">
                        Buat Nomor Kartu
                    </button>
                </form>

            @endif
        </div>
    </div>

    @if ($kartuTerpilih)

    <section class="preview-card">
        <h2>Preview ID Card</h2>

        <div class="id-card-print">
            <div class="id-card-header">
                <h2>Digital Library</h2>
                <p>Kartu Anggota Perpustakaan</p>
            </div>

            <div class="id-card-body">
                <div class="id-data">
                    <span>Nama Anggota</span>
                    <strong class="nama-kartu">{{ $detail->nama }}</strong>
                </div>

                <div class="id-data">
                    <span>Nomor Kartu</span>
                    <strong class="nomor-id">{{ $kartuTerpilih->nomor_kartu }}</strong>
                </div>

                <div class="id-data">
                    <span>Tipe Keanggotaan</span>
                    <strong>{{ $detail->tipe_keanggotaan }}</strong>
                </div>

                <div class="id-data">
                    <span>Email</span>
                    <strong>{{ $detail->email }}</strong>
                </div>
            </div>

            <div class="id-card-footer">
                Kartu Identitas Anggota Digital Library
            </div>
        </div>

        <button class="btn-print" onclick="window.print()">
            Cetak ID Card
        </button>
    </section>

    @endif

    @endif

</main>

</body>
</html>