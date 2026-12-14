<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran QRIS - Rainbow Roll Snack</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-2xl shadow-md max-w-md w-full text-center space-y-5">
        <h2 class="text-xl font-bold text-slate-800">Pembayaran QRIS</h2>
        <p class="text-sm text-slate-500">Kode Pesanan: <b>{{ $transaksi->kode_transaksi }}</b></p>
        
        <div class="bg-purple-50 p-4 rounded-xl">
            <p class="text-xs text-slate-500">Total Tagihan</p>
            <p class="text-2xl font-extrabold text-purple-700">Rp {{ number_format($transaksi->qty_harga, 0, ',', '.') }}</p>
        </div>

        <div class="border-2 border-dashed border-slate-300 p-4 rounded-xl flex justify-center">
            <img src="{{ asset('images/qris-toko.png') }}" alt="QRIS Toko" class="w-56 h-56 object-contain">
        </div>

        <p class="text-xs text-slate-500">Scan kode QRIS di atas menggunakan e-wallet atau mobile banking Anda, lalu tekan tombol konfirmasi di bawah.</p>

        <form action="{{ route('pesanan.konfirmasi_qris', $transaksi->id) }}" method="POST">
            @csrf
            <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow">
                ✓ Saya Sudah Bayar
            </button>
        </form>
    </div>
</body>
</html>