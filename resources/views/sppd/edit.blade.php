<!DOCTYPE html>
<html>
<head>
    <title>Edit SPPD</title>
</head>
<body>

    <h2>Form Edit SPPD</h2>

    <form action="{{ route('sppd.update', $sppd->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label>Pegawai ID</label><br>
            <input type="number" name="pegawai_id" value="{{ $sppd->pegawai_id }}" required>
        </div>

        <div>
            <label>Kegiatan ID</label><br>
            <input type="number" name="kegiatan_id" value="{{ $sppd->kegiatan_id }}" required>
        </div>

        <div>
            <label>Kota ID</label><br>
            <input type="number" name="kota_id" value="{{ $sppd->kota_id }}" required>
        </div>

        <div>
            <label>Tanggal Berangkat</label><br>
            <input type="date" name="tgl_berangkat" value="{{ $sppd->tgl_berangkat }}" required>
        </div>

        <div>
            <label>Tanggal Pulang</label><br>
            <input type="date" name="tgl_pulang" value="{{ $sppd->tgl_pulang }}" required>
        </div>

        <div>
            <label>Total Biaya</label><br>
            <input type="number" name="total_biaya" value="{{ $sppd->total_biaya }}" required>
        </div>

        <div>
            <label>Lampiran (Opsional)</label><br>

            @if($sppd->lampiran)
                <p>
                    Lampiran saat ini:
                    <a href="{{ asset('storage/' . $sppd->lampiran) }}" target="_blank">Lihat</a>
                </p>
            @endif

            <input type="file" name="lampiran">
        </div>

        <div>
            <label>Status</label><br>
            <select name="status">
                <option value="draft"   {{ $sppd->status == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="approve" {{ $sppd->status == 'approve' ? 'selected' : '' }}>Approve</option>
                <option value="reject"  {{ $sppd->status == 'reject' ? 'selected' : '' }}>Reject</option>
            </select>
        </div>

        <br>
        <button type="submit">Update</button>

    </form>

</body>
</html>
