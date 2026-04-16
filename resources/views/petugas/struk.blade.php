<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir - parKING</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Poppins:wght@400;600;700&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'JetBrains Mono', monospace; background: #f8fafc; display: flex; justify-content: center; padding: 40px; }
        .struk { width: 320px; background: white; border: 2px dashed #e2e8f0; border-radius: 16px; padding: 32px 24px; }
        .struk-header { text-align: center; border-bottom: 2px dashed #e2e8f0; padding-bottom: 16px; margin-bottom: 16px; }
        .struk-header h1 { font-family: 'Poppins', sans-serif; font-size: 24px; font-weight: 700; }
        .struk-header h1 span { color: #10B981; }
        .struk-header p { font-size: 11px; color: #94a3b8; margin-top: 4px; }
        .struk-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 12px; }
        .struk-row .label { color: #94a3b8; }
        .struk-row .value { font-weight: 700; color: #1e293b; text-align: right; }
        .struk-total { border-top: 2px dashed #e2e8f0; margin-top: 16px; padding-top: 16px; text-align: center; }
        .struk-total .amount { font-family: 'Poppins', sans-serif; font-size: 28px; font-weight: 700; color: #047857; }
        .struk-total .label { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px; }
        .struk-footer { text-align: center; margin-top: 16px; padding-top: 16px; border-top: 2px dashed #e2e8f0; }
        .struk-footer p { font-size: 10px; color: #94a3b8; }
        .btn-print { display: block; width: 100%; margin-top: 16px; padding: 12px; background: #10B981; color: white; border: none; border-radius: 12px; font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 14px; cursor: pointer; }
        .btn-print:hover { background: #047857; }
        .btn-back { display: block; width: 100%; margin-top: 8px; padding: 12px; background: #f1f5f9; color: #64748b; border: none; border-radius: 12px; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 14px; cursor: pointer; text-decoration: none; text-align: center; }
        @media print { .no-print { display: none !important; } body { padding: 0; } .struk { border: none; } }
    </style>
</head>
<body>
    <div>
        <div class="struk">
            <div class="struk-header">
                <h1>par<span>KING</span></h1>
                <p>Struk Transaksi Parkir</p>
            </div>

            <div class="struk-row"><span class="label">No. Transaksi</span><span class="value">#{{ str_pad($transaksi->id_parkir, 6, '0', STR_PAD_LEFT) }}</span></div>
            <div class="struk-row"><span class="label">Kode Tiket</span><span class="value">{{ $transaksi->kendaraan->kode_unik }}</span></div>
            <div class="struk-row"><span class="label">Jenis</span><span class="value" style="text-transform:capitalize">{{ $transaksi->kendaraan->jenis_kendaraan }}</span></div>
            <div class="struk-row"><span class="label">Area</span><span class="value">{{ $transaksi->area->nama_area }}</span></div>
            <div class="struk-row"><span class="label">Masuk</span><span class="value">{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</span></div>
            <div class="struk-row"><span class="label">Keluar</span><span class="value">{{ $transaksi->waktu_keluar ? $transaksi->waktu_keluar->format('d/m/Y H:i') : '-' }}</span></div>
            <div class="struk-row"><span class="label">Durasi</span><span class="value">{{ $transaksi->durasi_jam }} Jam</span></div>
            <div class="struk-row"><span class="label">Tarif/Jam</span><span class="value">Rp {{ number_format($transaksi->tarif->tarif_per_jam) }}</span></div>
            <div class="struk-row"><span class="label">Petugas</span><span class="value">{{ $transaksi->user->nama_lengkap }}</span></div>

            <div class="struk-total">
                <p class="label">Total Biaya</p>
                <p class="amount">Rp {{ number_format($transaksi->biaya_total) }}</p>
            </div>

            <div class="struk-footer">
                <p>Terima kasih telah menggunakan layanan parKING</p>
                <p style="margin-top: 4px">{{ now()->format('d M Y H:i:s') }}</p>
            </div>
        </div>

        <div class="no-print" style="width: 320px;">
            <button class="btn-print" onclick="window.print()">🖨️ Cetak Struk</button>
            <a href="{{ route('dashboard') }}" class="btn-back">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
