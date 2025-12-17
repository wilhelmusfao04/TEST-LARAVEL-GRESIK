<!-- resources/views/sppd/create.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Tambah SPPD</title>
</head>
<body>

    <h2>Form Tambah SPPD</h2>

    <form action="{{ route('sppd.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Pegawai ID</label><br>
            <input type="number" name="pegawai_id" required>
        </div>

        <div>
            <label>Kegiatan ID</label><br>
            <input type="number" name="kegiatan_id" required>
        </div>

        <div>
            <label>Kota ID</label><br>
            <input type="number" name="kota_id" required>
        </div>

        <div>
            <label>Tanggal Berangkat</label><br>
            <input type="date" name="tgl_berangkat" required>
        </div>

        <div>
            <label>Tanggal Pulang</label><br>
            <input type="date" name="tgl_pulang" required>
        </div>

        <div>
            <label>Total Biaya</label><br>
            <input type="number" name="total_biaya" required>
        </div>

        <div>
            <label>Lampiran (opsional)</label><br>
            <input type="file" name="lampiran">
        </div>

        <div>
            <label>Status</label><br>
            <select name="status">
                <option value="draft">Draft</option>
                <option value="approve">Approve</option>
                <option value="reject">Reject</option>
            </select>
        </div>

        <br>
        <button type="submit">Simpan</button>

    </form>

</body>
</html>
