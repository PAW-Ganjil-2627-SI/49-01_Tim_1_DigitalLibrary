
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota - Digital Library</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<header>
    <div class="navbar">
        <h2>Digital Library</h2>
        <nav>
    <a href="{{ route('anggota.create') }}">Tambah Anggota</a>
    <a class="aktif" href="{{ route('anggota.index') }}">Data Anggota</a>
    <a href="{{ route('kartu.index') }}">Nomor Kartu</a>
</nav>
    </div>
</header>

<main>
    <section class="judul">
        <h1>Pengelolaan Profil Anggota</h1>
        <p>Kelola profil dan tipe keanggotaan perpustakaan.</p>
    </section>

    <section class="section">
        <h2>Daftar Anggota</h2>

        <div class="table-box">
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Nomor Telepon</th>
                    <th>Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>Tipe</th>
                    <th>Aksi</th>
                </tr>

                @forelse ($anggota as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->nomor_telepon }}</td>
                    <td>{{ $item->tanggal_lahir }}</td>
                    <td>{{ $item->alamat }}</td>

                    <td>
                        <form action="{{ route('anggota.updateTipe', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <select name="tipe_keanggotaan">
                                <option value="Reguler" @selected($item->tipe_keanggotaan == 'Reguler')>Reguler</option>
                                <option value="Premium" @selected($item->tipe_keanggotaan == 'Premium')>Premium</option>
                            </select>

                            <button type="submit">Simpan</button>
                        </form>
                    </td>

                    <td class="aksi-anggota">
                        <a class="btn-kecil" href="{{ route('anggota.edit', $item->id) }}">Edit</a>

                        <form action="{{ route('anggota.destroy', $item->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus anggota ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-kecil btn-hapus-kecil">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">Belum ada data anggota.</td>
                </tr>
                @endforelse
            </table>
        </div>
    </section>
</main>

</body>
</html>
