<!-- resources/views/sppd/index.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Data SPPD</title>
</head>
<body>

    <h2>Daftar SPPD</h2>

    <a href="{{ route('sppd.create') }}">
        <button>+ Tambah SPPD</button>
    </a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pegawai ID</th>
                <th>Kegiatan ID</th>
                <th>Kota ID</th>
                <th>Tgl Berangkat</th>
                <th>Tgl Pulang</th>
                <th>Total Biaya</th>
                <th>Status</th>
                <th>Lampiran</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($data as $row)
            <tr>
                <td>{{ $row->id }}</td>
                <td>{{ $row->pegawai_id }}</td>
                <td>{{ $row->kegiatan_id }}</td>
                <td>{{ $row->kota_id }}</td>
                <td>{{ $row->tgl_berangkat }}</td>
                <td>{{ $row->tgl_pulang }}</td>
                <td>{{ $row->total_biaya }}</td>
                <td>{{ $row->status }}</td>
                <td>
                    {{-- ✅ tombol unduh PDF conclusion --}}
                    <a href="{{ route('sppd.conclusion.pdf', $row->id) }}"
                       target="_blank" rel="noopener">
                        PDF
                    </a>
                </td>
                <td>
                    <a href="{{ route('sppd.edit', $row->id) }}">Edit</a>

                    <form action="{{ route('sppd.destroy', $row->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

</body>
</html>
