<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karcis Parkir - {{ $transaksi->kendaraan->kode_unik }}</title>
    <style>
        /* Desain Khusus Thermal Printer & Tampilan Layar Hitam Putih murni */
        @import url('https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap');
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Space Mono', monospace; 
            background: #e2e8f0; 
            display: flex; 
            justify-content: center; 
            padding: 40px; 
            color: #000;
        }
        
        .karcis-wrapper {
            background: #fff;
            width: 300px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .font-bold { font-weight: 700; }
        .text-sm { font-size: 12px; }
        .text-xs { font-size: 10px; }
        .text-lg { font-size: 18px; }
        
        .dashed-line {
            border-top: 1.5px dashed #000;
            margin: 12px 0;
        }

        .flex-between {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .qr-section {
            display: flex;
            justify-content: center;
            margin: 15px 0;
        }
        
        #qrcode {
            border: 2px solid #000;
            padding: 6px;
        }

        .kode-unik-text {
            font-size: 22px;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        /* Tombol layar (Tidak akan ikut dicetak) */
        .actions { margin-top: 20px; display: flex; gap: 10px; }
        .btn { 
            flex: 1; padding: 10px; border: none; font-family: inherit; font-weight: 700; 
            font-size: 12px; cursor: pointer; text-align: center; text-decoration: none; 
            text-transform: uppercase; border: 1px solid #000; transition: background 0.2s;
        }
        .btn-print { background: #000; color: #fff; }
        .btn-print:hover { background: #333; }
        .btn-back { background: #fff; color: #000; }
        .btn-back:hover { background: #f1f5f9; }

        @media print { 
            @page { margin: 0; width: 80mm; }
            body { padding: 0; background: white; justify-content: flex-start; } 
            .karcis-wrapper { width: 100%; box-shadow: none; padding: 10px; }
            .no-print { display: none !important; } 
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body>
    <div>
        <!-- Konten Fisik Kertas Karcis -->
        <div class="karcis-wrapper">
            
            <div class="text-center">
                <h1 class="text-lg font-bold">SYSTEM PARKING</h1>
                <p class="text-sm">TIKET MASUK @if($tipe == 'biasa') (CETAK) @endif</p>
                <p class="text-xs">JL. RAYA UTAMA NO. 123</p>
            </div>

            <div class="dashed-line"></div>

            <div class="flex-between text-sm">
                <span>Plat No</span>
                <span class="font-bold">{{ $transaksi->kendaraan->plat_nomor ?? 'TIDAK TERBACA' }}</span>
            </div>
            <div class="flex-between text-sm">
                <span>Kendaraan</span>
                <span class="font-bold uppercase">{{ $transaksi->kendaraan->jenis_kendaraan }}</span>
            </div>
            <div class="flex-between text-sm">
                <span>Masuk</span>
                <span class="font-bold">{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</span>
            </div>

            <div class="dashed-line"></div>

            <div class="qr-section">
                <div id="qrcode"></div>
            </div>

            <div class="text-center font-bold kode-unik-text">
                {{ $transaksi->kendaraan->kode_unik }}
            </div>

            <div class="dashed-line"></div>

            <div class="flex-between text-xs">
                <span>Gate / Area</span>
                <span>{{ $transaksi->area->nama_area }}</span>
            </div>
            <div class="flex-between text-xs">
                <span>Operator</span>
                <span>{{ substr($transaksi->user->nama_lengkap, 0, 15) }}</span>
            </div>

            <div class="dashed-line"></div>

            <div class="text-center text-xs" style="margin-top: 15px;">
                TIDAK MENERIMA TIKET HILANG<br>
                HILANG / RUSAK = DENDA RP 50.000<br>
                <br>
                -- TERIMA KASIH --
            </div>
        </div>

        <!-- Tombol Aksi Layar -->
        <div class="actions no-print">
            <a href="{{ route('kiosk.masuk') }}" class="btn btn-back">KEMBALI</a>
            <button class="btn btn-print" onclick="window.print()">PRINT</button>
        </div>
    </div>

    <script>
        let qrTarget = "{{ $tipe == 'digital' && $transaksi->token_download ? route('publik.tiket', $transaksi->token_download) : $transaksi->kendaraan->kode_unik }}";

        new QRCode(document.getElementById("qrcode"), {
            text: qrTarget,
            width: 130,
            height: 130,
            colorDark : "#000000",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.M
        });
        
        setTimeout(() => {
            window.print();
        }, 500);
    </script>
</body>
</html>
