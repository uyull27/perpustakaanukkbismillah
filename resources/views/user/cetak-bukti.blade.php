<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .content {
            margin: 20px 0;
        }
        .info-row {
            display: flex;
            margin: 10px 0;
        }
        .info-label {
            width: 200px;
            font-weight: bold;
        }
        .info-value {
            flex: 1;
        }
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .status-selesai {
            background: #d4edda;
            color: #155724;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        .signature {
            margin-top: 80px;
            text-align: center;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PERPUSTAKAAN</h1>
        <p>Bukti Peminjaman Buku</p>
    </div>

    <div class="content">
        <div class="info-row">
            <div class="info-label">Nama Peminjam</div>
            <div class="info-value">: {{ $peminjaman->nama_peminjam }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Judul Buku</div>
            <div class="info-value">: {{ $peminjaman->buku->judul }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Penulis</div>
            <div class="info-value">: {{ $peminjaman->buku->penulis }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Penerbit</div>
            <div class="info-value">: {{ $peminjaman->buku->penerbit }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Pinjam</div>
            <div class="info-value">: {{ $peminjaman->tanggal_pinjam->format('d F Y') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Kembali</div>
            <div class="info-value">: {{ $peminjaman->tanggal_kembali->format('d F Y') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Status</div>
            <div class="info-value">: <span class="status status-selesai">DIKEMBALIKAN</span></div>
        </div>
    </div>

    <div class="footer">
        <p>{{ now()->format('d F Y') }}</p>
        <div class="signature">
            <p>Petugas Perpustakaan</p>
            <br><br><br>
            <p>_____________________</p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()" style="padding: 10px 30px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
            Cetak Bukti
        </button>
        <button onclick="window.close()" style="padding: 10px 30px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-left: 10px;">
            Tutup
        </button>
    </div>
</body>
</html>
