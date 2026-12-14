<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $transaksi->kode_transaksi }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 16px;
        }
        .header {
            text-align: center;
            border-bottom: 1.5px dashed #94a3b8;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            color: #6d28d9;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #64748b;
        }
        .info-table {
            width: 100%;
            margin-bottom: 12px;
            font-size: 10.5px;
        }
        .info-table td {
            padding: 2px 0;
        }
        .info-table td.right {
            text-align: right;
            font-weight: bold;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            border-top: 1.5px dashed #94a3b8;
            border-bottom: 1.5px dashed #94a3b8;
            margin-bottom: 12px;
        }
        .items-table th {
            text-align: left;
            padding: 6px 0;
            font-size: 10px;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
        }
        .items-table td {
            padding: 6px 0;
            vertical-align: top;
        }
        .items-table .right {
            text-align: right;
        }
        .total-table {
            width: 100%;
            font-size: 12px;
            font-weight: bold;
        }
        .total-table td.right {
            text-align: right;
            color: #6d28d9;
            font-size: 14px;
        }
        .note-box {
            margin-top: 10px;
            padding: 8px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 18px;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>RAINBOW ROLL SNACK</h2>
        <p>Bukti Transaksi & Pre-Order</p>
    </div>

    <table class="info-table">
        <tr>
            <td>Kode Transaksi</td>
            <td class="right">{{ $transaksi->kode_transaksi }}</td>
        </tr>
        <tr>
            <td>Tanggal Transaksi</td>
            <td class="right">{{ $transaksi->created_at->format('d M Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td>Jadwal Ambil</td>
            <td class="right">{{ \Carbon\Carbon::parse($transaksi->tanggal_ambil)->format('d M Y') }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td class="right">{{ $transaksi->pelanggan->nama ?? 'Pelanggan Walk-in' }}</td>
        </tr>
        @if($transaksi->kasir)
        <tr>
            <td>Kasir</td>
            <td class="right">{{ $transaksi->kasir->nama }}</td>
        </tr>
        @endif
        <tr>
            <td>Metode Pembayaran</td>
            <td class="right">{{ strtoupper($transaksi->metode_pembayaran) }}</td>
        </tr>
        <tr>
            <td>Status Pembayaran</td>
            <td class="right">{{ $transaksi->status_pembayaran === 'sudah_dibayar' ? 'LUNAS' : 'BELUM DIBAYAR' }}</td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th class="right">Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->details as $detail)
            <tr>
                <td>
                    <strong>{{ $detail->barang->nama ?? 'Produk' }}</strong><br>
                    <span style="font-size: 9.5px; color: #64748b;">
                        @ Rp {{ number_format($detail->subtotal_harga / max($detail->qty, 1), 0, ',', '.') }}
                    </span>
                </td>
                <td class="right">{{ $detail->qty }}x</td>
                <td class="right">Rp {{ number_format($detail->subtotal_harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="total-table">
        <tr>
            <td>TOTAL BAYAR</td>
            <td class="right">Rp {{ number_format($transaksi->qty_harga, 0, ',', '.') }}</td>
        </tr>
        @if($transaksi->metode_pembayaran === 'tunai' && $transaksi->nominal > 0)
        <tr style="font-size: 10.5px; font-weight: normal; color: #475569;">
            <td>Tunai Diterima</td>
            <td style="text-align: right;">Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}</td>
        </tr>
        <tr style="font-size: 10.5px; font-weight: normal; color: #059669;">
            <td>Kembalian</td>
            <td style="text-align: right;">Rp {{ number_format(max(0, $transaksi->nominal - $transaksi->qty_harga), 0, ',', '.') }}</td>
        </tr>
        @endif
    </table>

    @if($transaksi->catatan)
    <div class="note-box">
        <strong>Catatan:</strong> {{ $transaksi->catatan }}
    </div>
    @endif

    <div class="footer">
        <p>Terima kasih telah memesan di Rainbow Roll Snack!</p>
        <p>Simpan struk ini sebagai bukti pengambilan pesanan.</p>
    </div>
</body>
</html>