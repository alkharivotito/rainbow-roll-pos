<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir POS - Rainbow Roll Snack</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased h-screen flex flex-col overflow-hidden">

    <!-- HEADER KASIR -->
    <header class="bg-purple-700 text-white px-6 py-3.5 shadow-md flex flex-wrap justify-between items-center gap-3 shrink-0">
        <div class="flex items-center gap-3">
            <span class="text-2xl">🌈</span>
            <div>
                <h1 class="font-extrabold text-lg leading-tight tracking-tight">Kasir POS — Rainbow Roll</h1>
                <p class="text-xs text-purple-200">Shift Kasir: <b>{{ auth()->user()->nama ?? 'Kasir' }}</b> • {{ now()->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Navigasi Tab Mode Kasir -->
        <div class="flex items-center gap-1.5 bg-purple-900/50 p-1 rounded-xl">
            <button type="button" onclick="switchTab('pos')" id="tab-pos" class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-bold bg-white text-purple-700 shadow-sm transition">
                🛒 Transaksi Baru
            </button>
            <button type="button" onclick="switchTab('preorder')" id="tab-preorder" class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-bold text-purple-100 hover:text-white transition flex items-center gap-1.5">
                📦 Ambil Pre-Order
                @if(isset($pesananOnline) && $pesananOnline->count() > 0)
                    <span class="bg-amber-400 text-slate-900 text-xs px-2 py-0.5 rounded-full font-extrabold">
                        {{ $pesananOnline->count() }}
                    </span>
                @endif
            </button>
            <button type="button" onclick="switchTab('riwayat')" id="tab-riwayat" class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-bold text-purple-100 hover:text-white transition flex items-center gap-1.5">
                📊 Riwayat Hari Ini
                @if(isset($riwayatHariIni) && $riwayatHariIni->count() > 0)
                    <span class="bg-emerald-400 text-slate-900 text-xs px-2 py-0.5 rounded-full font-extrabold">
                        {{ $riwayatHariIni->count() }}
                    </span>
                @endif
            </button>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="text-xs font-semibold bg-white/15 hover:bg-white/25 px-3 py-2 rounded-lg transition">
                Lihat Web
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs font-semibold bg-red-500 hover:bg-red-600 px-3.5 py-2 rounded-lg shadow-sm transition">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="bg-emerald-600 text-white text-sm font-semibold px-6 py-2.5 flex justify-between items-center shrink-0">
            <span>✅ {{ session('success') }}</span>
            @if(session('transaksi_id'))
                <a href="{{ route('struk.cetak', session('transaksi_id')) }}" target="_blank" class="bg-white text-emerald-700 px-3 py-1 rounded-lg text-xs font-bold hover:bg-emerald-50">
                    🖨️ Cetak Struk PDF
                </a>
            @endif
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-600 text-white text-sm font-semibold px-6 py-2.5 shrink-0">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <!-- MODE 1: TRANSAKSI KASIR LANGSUNG (WALK-IN POS) -->
    <main id="view-pos" class="flex-1 flex flex-col lg:flex-row overflow-hidden">
        
        <!-- KOLOM KIRI: KATALOG MENU CEPAT -->
        <section class="flex-1 flex flex-col p-5 overflow-hidden">
            <div class="mb-4 flex gap-3">
                <input type="text" id="search-menu" onkeyup="filterMenu()" placeholder="🔍 Ketik nama varian kue untuk mencari cepat..." 
                       class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <div id="menu-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-4 overflow-y-auto pr-1 pb-6">
                @foreach($barangs as $barang)
                <button type="button" 
                        onclick="tambahItem(Number(this.dataset.id), this.dataset.namaAsli, Number(this.dataset.harga), Number(this.dataset.stok))"
                        data-id="{{ $barang->id }}"
                        data-nama-asli="{{ $barang->nama }}"
                        data-harga="{{ $barang->harga_jual }}"
                        data-stok="{{ $barang->stok }}"
                        data-nama="{{ strtolower($barang->nama) }}"
                        {{ $barang->stok <= 0 ? 'disabled' : '' }}
                        class="menu-card group bg-white rounded-2xl p-3.5 border border-slate-200 shadow-sm hover:border-purple-500 hover:shadow-md active:scale-95 transition text-left flex flex-col justify-between disabled:opacity-50 disabled:cursor-not-allowed">
                    
                    <div>
                        <div class="h-28 bg-slate-100 rounded-xl overflow-hidden mb-3 flex items-center justify-center relative">
                            @if($barang->alamat_gambar)
                                <img src="{{ asset('storage/' . $barang->alamat_gambar) }}" alt="{{ $barang->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                            @else
                                <span class="text-4xl">🍰</span>
                            @endif
                            <span class="absolute top-2 right-2 text-[11px] font-bold px-2 py-0.5 rounded-full {{ $barang->stok > 5 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                Stok: {{ $barang->stok }}
                            </span>
                        </div>
                        <h3 class="font-bold text-slate-800 text-sm leading-snug line-clamp-2">{{ $barang->nama }}</h3>
                    </div>

                    <div class="mt-3 pt-2 border-t border-slate-100 flex justify-between items-center">
                        <span class="font-extrabold text-purple-700 text-sm">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</span>
                        <span class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 group-hover:bg-purple-600 group-hover:text-white flex items-center justify-center font-bold text-base transition">+</span>
                    </div>
                </button>
                @endforeach
            </div>
        </section>

        <!-- KOLOM KANAN: KERANJANG & PEMBAYARAN -->
        <aside class="w-full lg:w-[420px] bg-white border-l border-slate-200 flex flex-col shadow-lg shrink-0">
            <div class="px-5 py-3.5 border-b border-slate-100 flex justify-between items-center">
                <h2 class="font-extrabold text-slate-800 text-base">🧾 Rincian Pesanan</h2>
                <button type="button" onclick="kosongkanKeranjang()" class="text-xs font-semibold text-red-500 hover:text-red-700">
                    Hapus Semua
                </button>
            </div>

            <div id="cart-items" class="flex-1 overflow-y-auto p-4 space-y-2.5">
                <div id="empty-cart-msg" class="h-full flex flex-col items-center justify-center text-slate-400 text-center py-10">
                    <span class="text-4xl mb-2">🛍️</span>
                    <p class="text-sm font-medium">Belum ada produk dipilih</p>
                    <p class="text-xs mt-1">Klik kartu produk di sebelah kiri untuk menambahkan</p>
                </div>
            </div>

            <form action="{{ route('kasir.checkout') }}" method="POST" id="form-checkout" class="p-5 bg-slate-50 border-t border-slate-200 space-y-3.5">
                @csrf
                <input type="hidden" name="items" id="input-items">

                <div class="flex justify-between items-center">
                    <span class="text-sm font-semibold text-slate-600">Total Tagihan</span>
                    <span id="display-total" class="text-2xl font-extrabold text-purple-700">Rp 0</span>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="metode_pembayaran" value="tunai" checked onchange="toggleMetodeBayar()" class="peer hidden">
                        <div class="py-2 text-center text-xs font-bold rounded-xl border border-slate-300 bg-white peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-600 transition">
                            💵 Tunai (Cash)
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="metode_pembayaran" value="qris" onchange="toggleMetodeBayar()" class="peer hidden">
                        <div class="py-2 text-center text-xs font-bold rounded-xl border border-slate-300 bg-white peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-600 transition">
                            📱 QRIS
                        </div>
                    </label>
                </div>

                <div id="box-tunai" class="space-y-2">
                    <div class="flex items-center gap-2">
                        <input type="number" id="input-bayar" name="uang_bayar" oninput="hitungKembalian()" placeholder="Nominal uang diterima..." 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-bold focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <button type="button" onclick="setUangPas()" class="shrink-0 px-3 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold rounded-xl transition">
                            Uang Pas
                        </button>
                    </div>
                    <div class="flex justify-between text-xs font-bold px-1">
                        <span class="text-slate-500">Kembalian:</span>
                        <span id="display-kembalian" class="text-emerald-600 text-sm">Rp 0</span>
                    </div>
                </div>

                <div id="box-qris" class="hidden p-3 bg-purple-100/70 border border-purple-200 rounded-xl text-center text-xs text-purple-900">
                    Pastikan pelanggan sudah memindai kode QRIS toko dan pembayaran berhasil sebelum menekan tombol proses.
                </div>

                <button type="submit" id="btn-submit" disabled 
                        class="w-full py-3.5 bg-purple-600 hover:bg-purple-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-extrabold rounded-xl shadow-md transition">
                    Proses Pembayaran
                </button>
            </form>
        </aside>
    </main>

    <!-- MODE 2: DAFTAR PESANAN PRE-ORDER ONLINE YANG SIAP DIAMBIL -->
    <main id="view-preorder" class="hidden flex-1 overflow-y-auto p-6 max-w-6xl mx-auto w-full">
        <div class="mb-6">
            <h2 class="text-xl font-extrabold text-slate-900">Pesanan Pre-Order Pelanggan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Konfirmasi pembayaran tunai & pengambilan pesanan ketika pelanggan datang ke toko</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase">
                        <th class="py-3.5 px-4">Kode Transaksi</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Tgl Ambil</th>
                        <th class="py-3.5 px-4">Total</th>
                        <th class="py-3.5 px-4">Pembayaran</th>
                        <th class="py-3.5 px-4">Status Pesanan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($pesananOnline ?? [] as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-mono font-bold text-purple-700">{{ $order->kode_transaksi }}</td>
                        <td class="py-3.5 px-4 font-semibold">{{ $order->pelanggan->nama ?? 'Pelanggan' }}</td>
                        <td class="py-3.5 px-4 text-slate-600">{{ \Carbon\Carbon::parse($order->tanggal_ambil)->format('d M Y') }}</td>
                        <td class="py-3.5 px-4 font-bold">Rp {{ number_format($order->qty_harga, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4">
                            @if($order->status_pembayaran === 'sudah_dibayar')
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">
                                    Lunas ({{ strtoupper($order->metode_pembayaran) }})
                                </span>
                            @else
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-red-100 text-red-700">
                                    Belum Bayar ({{ strtoupper($order->metode_pembayaran) }})
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">
                                {{ ucfirst($order->status_pesanan) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right space-x-1">
                            @if($order->status_pembayaran === 'belum_dibayar')
                                <form action="{{ route('kasir.pesanan.bayar', $order->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Konfirmasi pembayaran tunai diterima?')" 
                                            class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                        💵 Terima Tunai
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('kasir.pesanan.status', $order->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" onclick="return confirm('Konfirmasi pesanan ini sudah diambil pelanggan?')" 
                                        class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                    ✓ Selesai Diambil
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-sm">
                            Belum ada pesanan Pre-Order yang menunggu pengambilan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- MODE 3: RIWAYAT PEMBELIAN & PENDAPATAN HARI INI -->
    <main id="view-riwayat" class="hidden flex-1 overflow-y-auto p-6 max-w-6xl mx-auto w-full space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Riwayat Transaksi & Pendapatan Hari Ini</h2>
                <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi transaksi langsung (POS) dan pesanan Pre-Order pada {{ now()->format('d M Y') }}</p>
            </div>
        </div>

        <!-- KARTU RINGKASAN PENDAPATAN HARIAN -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pendapatan Hari Ini</p>
                <p class="text-2xl font-extrabold text-purple-700 mt-1">Rp {{ number_format($pendapatanHariIni ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-1">Dari {{ ($riwayatHariIni ?? collect())->where('status_pembayaran', 'sudah_dibayar')->count() }} transaksi lunas</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">💵 Pembayaran Tunai</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($pendapatanTunai ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-1">Uang fisik di laci kasir</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">📱 Pembayaran QRIS</p>
                <p class="text-2xl font-extrabold text-indigo-600 mt-1">Rp {{ number_format($pendapatanQris ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-1">Masuk ke rekening toko</p>
            </div>
        </div>

        <!-- TABEL RIWAYAT TRANSAKSI HARI INI -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase">
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Kode Transaksi</th>
                        <th class="py-3.5 px-4">Jenis</th>
                        <th class="py-3.5 px-4">Rincian Produk</th>
                        <th class="py-3.5 px-4">Metode</th>
                        <th class="py-3.5 px-4">Total</th>
                        <th class="py-3.5 px-4 text-right">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($riwayatHariIni ?? [] as $trx)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 text-xs font-semibold text-slate-500 whitespace-nowrap">
                            {{ $trx->updated_at->format('H:i') }} WIB
                        </td>
                        <td class="py-3.5 px-4 font-mono font-bold text-purple-700 whitespace-nowrap">
                            {{ $trx->kode_transaksi }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if(str_starts_with($trx->kode_transaksi, 'POS-'))
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-purple-100 text-purple-700">Kasir POS</span>
                            @else
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">Pre-Order</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-700">
                            @foreach($trx->details as $d)
                                <div>• {{ $d->barang->nama ?? 'Produk' }} <b>({{ $d->qty }}x)</b></div>
                            @endforeach
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $trx->status_pembayaran === 'sudah_dibayar' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                {{ strtoupper($trx->metode_pembayaran) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-extrabold text-slate-900 whitespace-nowrap">
                            Rp {{ number_format($trx->qty_harga, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('struk.cetak', $trx->id) }}" target="_blank" 
                               class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-purple-600 text-slate-700 hover:text-white text-xs font-bold rounded-lg transition">
                                🖨️ PDF
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-sm">
                            Belum ada transaksi yang tercatat hari ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- SCRIPT INTERAKSI KASIR POS -->
    <script>
        let cart = [];
        let totalHarga = 0;

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function tambahItem(id, nama, harga, stokMax) {
            const existing = cart.find(item => item.id === id);
            if (existing) {
                if (existing.qty < stokMax) {
                    existing.qty++;
                } else {
                    alert('Stok ' + nama + ' tidak mencukupi!');
                    return;
                }
            } else {
                cart.push({ id, nama, harga, qty: 1, stokMax });
            }
            renderCart();
        }

        function ubahQty(id, delta) {
            const index = cart.findIndex(item => item.id === id);
            if (index === -1) return;

            const item = cart[index];
            if (item.qty + delta <= 0) {
                cart.splice(index, 1);
            } else if (item.qty + delta <= item.stokMax) {
                item.qty += delta;
            } else {
                alert('Melebihi batas stok tersedia!');
            }
            renderCart();
        }

        function kosongkanKeranjang() {
            cart = [];
            document.getElementById('input-bayar').value = '';
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            const emptyMsg = document.getElementById('empty-cart-msg');
            totalHarga = 0;

            if (cart.length === 0) {
                container.innerHTML = '';
                container.appendChild(emptyMsg);
                emptyMsg.classList.remove('hidden');
                document.getElementById('display-total').innerText = 'Rp 0';
                document.getElementById('input-items').value = '';
                document.getElementById('btn-submit').disabled = true;
                hitungKembalian();
                return;
            }

            let html = '';
            cart.forEach(item => {
                const subtotal = item.harga * item.qty;
                totalHarga += subtotal;
                html += `
                    <div class="flex items-center justify-between bg-slate-50 p-3 rounded-xl border border-slate-200/80">
                        <div class="pr-2">
                            <p class="font-bold text-xs text-slate-800 leading-snug">${item.nama}</p>
                            <p class="text-xs text-purple-600 font-semibold mt-0.5">${formatRupiah(item.harga)}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" onclick="ubahQty(${item.id}, -1)" class="w-7 h-7 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 font-bold text-slate-700">-</button>
                            <span class="w-6 text-center text-xs font-extrabold">${item.qty}</span>
                            <button type="button" onclick="ubahQty(${item.id}, 1)" class="w-7 h-7 rounded-lg bg-purple-600 hover:bg-purple-700 font-bold text-white">+</button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            document.getElementById('display-total').innerText = formatRupiah(totalHarga);
            document.getElementById('input-items').value = JSON.stringify(cart);
            hitungKembalian();
        }

        function setUangPas() {
            document.getElementById('input-bayar').value = totalHarga;
            hitungKembalian();
        }

        function hitungKembalian() {
            const metode = document.querySelector('input[name="metode_pembayaran"]:checked').value;
            const btnSubmit = document.getElementById('btn-submit');
            const displayKembalian = document.getElementById('display-kembalian');

            if (cart.length === 0) {
                btnSubmit.disabled = true;
                displayKembalian.innerText = 'Rp 0';
                return;
            }

            if (metode === 'qris') {
                btnSubmit.disabled = false;
                return;
            }

            const bayar = parseInt(document.getElementById('input-bayar').value) || 0;
            const kembalian = bayar - totalHarga;

            if (kembalian >= 0) {
                displayKembalian.innerText = formatRupiah(kembalian);
                displayKembalian.classList.remove('text-red-500');
                displayKembalian.classList.add('text-emerald-600');
                btnSubmit.disabled = false;
            } else {
                displayKembalian.innerText = 'Kurang ' + formatRupiah(Math.abs(kembalian));
                displayKembalian.classList.add('text-red-500');
                displayKembalian.classList.remove('text-emerald-600');
                btnSubmit.disabled = true;
            }
        }

        function toggleMetodeBayar() {
            const metode = document.querySelector('input[name="metode_pembayaran"]:checked').value;
            document.getElementById('box-tunai').classList.toggle('hidden', metode !== 'tunai');
            document.getElementById('box-qris').classList.toggle('hidden', metode !== 'qris');
            hitungKembalian();
        }

        function filterMenu() {
            const keyword = document.getElementById('search-menu').value.toLowerCase();
            document.querySelectorAll('.menu-card').forEach(card => {
                const nama = card.dataset.nama;
                card.classList.toggle('hidden', !nama.includes(keyword));
            });
        }

        function switchTab(tab) {
            const tabs = ['pos', 'preorder', 'riwayat'];
            const activeClass = 'px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-bold bg-white text-purple-700 shadow-sm transition flex items-center gap-1.5';
            const inactiveClass = 'px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-bold text-purple-100 hover:text-white transition flex items-center gap-1.5';

            tabs.forEach(t => {
                const isSelected = t === tab;
                document.getElementById('view-' + t).classList.toggle('hidden', !isSelected);
                document.getElementById('tab-' + t).className = isSelected ? activeClass : inactiveClass;
            });
        }
    </script>
</body>
</html>