<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengembalian Buku</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 24px;
            color: #667eea;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 12px;
            color: #666;
        }

        .info {
            margin-bottom: 20px;
        }

        .info table {
            width: 100%;
        }

        .info td {
            padding: 5px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.data th {
            background: #667eea;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11px;
            border: 1px solid #667eea;
        }

        table.data td {
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 11px;
        }

        table.data tr:nth-child(even) {
            background: #f8f9fa;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-secondary {
            background: #e2e3e5;
            color: #383d41;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }

        .signature {
            margin-top: 60px;
            text-align: right;
        }

        .signature-line {
            display: inline-block;
            width: 200px;
            border-top: 1px solid #000;
            margin-top: 50px;
        }

        @media print {
            body {
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-btn:hover {
            background: #5568d3;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .summary-box {
            flex: 1;
            padding: 15px;
            border: 2px solid #667eea;
            border-radius: 8px;
            text-align: center;
        }

        .summary-box h3 {
            font-size: 24px;
            color: #667eea;
            margin-bottom: 5px;
        }

        .summary-box p {
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">
        🖨️ Cetak Laporan
    </button>

    <div class="header">
        <h1>PERPUSTAKAAN DIGITAL</h1>
        <h2>LAPORAN PEMINJAMAN DAN PENGEMBALIAN</h2>
        <p>Tanggal Cetak: {{ date('d F Y, H:i') }} WIB</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td width="150"><strong>Periode</strong></td>
                <td>: Semua Data</td>
            </tr>
            <tr>
                <td><strong>Total Transaksi</strong></td>
                <td>: {{ $peminjamans->count() }} Transaksi</td>
            </tr>
            <tr>
                <td><strong>Dicetak Oleh</strong></td>
                <td>: {{ auth()->user()->name }} (Petugas)</td>
            </tr>
        </table>
    </div>

    <div class="summary">
        <div class="summary-box">
            <h3>{{ $peminjamans->where('status', 'menunggu_konfirmasi')->count() }}</h3>
            <p>Menunggu Konfirmasi</p>
        </div>
        <div class="summary-box">
            <h3>{{ $peminjamans->where('status', 'dipinjam')->count() }}</h3>
            <p>Sedang Dipinjam</p>
        </div>
        <div class="summary-box">
            <h3>{{ $peminjamans->where('status', 'menunggu_pengembalian')->count() }}</h3>
            <p>Menunggu Pengembalian</p>
        </div>
        <div class="summary-box">
            <h3>{{ $peminjamans->where('status', 'dikembalikan')->count() }}</h3>
            <p>Dikembalikan</p>
        </div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th width="80">Tgl Pinjam</th>
                <th width="80">Tgl Kembali</th>
                <th width="120">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamans as $index => $peminjaman)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $peminjaman->nama_peminjam }}</td>
                <td>
                    <strong>{{ $peminjaman->buku->judul }}</strong><br>
                    <small>{{ $peminjaman->buku->penulis }}</small>
                </td>
                <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $peminjaman->tanggal_kembali->format('d/m/Y') }}</td>
                <td>
                    @if($peminjaman->status == 'menunggu_konfirmasi')
                        <span class="badge badge-warning">Menunggu Konfirmasi</span>
                    @elseif($peminjaman->status == 'dipinjam')
                        <span class="badge badge-success">Dipinjam</span>
                    @elseif($peminjaman->status == 'menunggu_pengembalian')
                        <span class="badge badge-info">Menunggu Pengembalian</span>
                    @elseif($peminjaman->status == 'dikembalikan')
                        <span class="badge badge-secondary">Dikembalikan</span>
                    @elseif($peminjaman->status == 'ditolak')
                        <span class="badge badge-danger">Ditolak</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">
                    Tidak ada data peminjaman
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d F Y, H:i:s') }} WIB</p>
    </div>

    <div class="signature">
        <p>Petugas Perpustakaan</p>
        <div class="signature-line"></div>
        <p><strong>{{ auth()->user()->name }}</strong></p>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
