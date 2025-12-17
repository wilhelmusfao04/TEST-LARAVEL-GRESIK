<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Conclusion SPPD #{{ $sppd->id }}</title>
    <style>
        @page { margin: 24px 28px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        .header { text-align: center; margin-bottom: 14px; }
        .title { font-size: 16px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 12px; margin: 4px 0 0 0; }

        .meta { margin-top: 10px; }
        .meta table { width: 100%; border-collapse: collapse; }
        .meta td { padding: 4px 0; vertical-align: top; }

        .box { margin-top: 14px; }
        .box-title { font-weight: bold; margin-bottom: 6px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #333; padding: 8px; }
        .table th { text-align: left; }

        .signature { width: 100%; margin-top: 26px; }
        .signature td { width: 50%; vertical-align: top; text-align: center; }
        .sign-line { margin-top: 60px; border-top: 1px solid #333; display: inline-block; width: 220px; }

        .muted { color: #555; font-size: 11px; }
    </style>
</head>
<body>
@php
    use Illuminate\Support\Carbon;

    $tglBerangkat = $sppd->tgl_berangkat ? Carbon::parse($sppd->tgl_berangkat) : null;
    $tglPulang = $sppd->tgl_pulang ? Carbon::parse($sppd->tgl_pulang) : null;

    $durasiHari = null;
    if ($tglBerangkat && $tglPulang && $tglPulang->greaterThanOrEqualTo($tglBerangkat)) {
        $durasiHari = $tglBerangkat->diffInDays($tglPulang) + 1;
    }

    $totalBiaya = is_numeric($sppd->total_biaya ?? null) ? (float) $sppd->total_biaya : null;
    $lampiranNama = $sppd->lampiran ? basename($sppd->lampiran) : null;
@endphp

<div class="header">
    <p class="title">CONCLUSION / KESIMPULAN SPPD</p>
    <p class="subtitle">Nomor: SPPD-{{ str_pad($sppd->id, 5, '0', STR_PAD_LEFT) }}</p>
    <div class="muted">Dicetak: {{ $generatedAt->format('d-m-Y H:i:s') }}</div>
</div>

<div class="meta">
    <table>
        <tr>
            <td style="width: 160px;">ID SPPD</td>
            <td>: {{ $sppd->id }}</td>
        </tr>
        <tr>
            <td>Pegawai ID</td>
            <td>: {{ $sppd->pegawai_id ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kegiatan ID</td>
            <td>: {{ $sppd->kegiatan_id ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kota ID</td>
            <td>: {{ $sppd->kota_id ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tgl Berangkat</td>
            <td>: {{ $tglBerangkat ? $tglBerangkat->format('d-m-Y') : '-' }}</td>
        </tr>
        <tr>
            <td>Tgl Pulang</td>
            <td>: {{ $tglPulang ? $tglPulang->format('d-m-Y') : '-' }}</td>
        </tr>
        <tr>
            <td>Durasi</td>
            <td>: {{ $durasiHari ? $durasiHari . ' hari' : '-' }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>: {{ $sppd->status ?? '-' }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>: {{ $lampiranNama ?? '-' }}</td>
        </tr>
    </table>
</div>

<div class="box">
    <div class="box-title">Ringkasan Biaya</div>
    <table class="table">
        <tr>
            <th style="width: 200px;">Total Biaya</th>
            <td>
                @if(!is_null($totalBiaya))
                    Rp {{ number_format($totalBiaya, 2, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>Kesimpulan</th>
            <td>
                Perjalanan dinas telah dicatat pada sistem dengan status
                <b>{{ $sppd->status ?? '-' }}</b>.
                @if($durasiHari)
                    Durasi perjalanan <b>{{ $durasiHari }}</b> hari.
                @endif
                Total biaya tercatat
                <b>
                    @if(!is_null($totalBiaya))
                        Rp {{ number_format($totalBiaya, 2, ',', '.') }}
                    @else
                        -
                    @endif
                </b>.
            </td>
        </tr>
    </table>
</div>

<table class="signature">
    <tr>
        <td>
            Mengetahui,<br>
            Atasan / Pejabat Berwenang
            <div class="sign-line"></div>
            <div class="muted">(Nama & NIP)</div>
        </td>
        <td>
            Dibuat oleh,<br>
            Pegawai
            <div class="sign-line"></div>
            <div class="muted">(Nama & NIP)</div>
        </td>
    </tr>
</table>

<div class="muted" style="margin-top: 16px;">
    Catatan: Dokumen ini dihasilkan otomatis oleh sistem.
</div>

</body>
</html>
