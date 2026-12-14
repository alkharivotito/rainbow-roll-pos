<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Manager - Rainbow Roll Snack</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- NAVBAR MANAGER -->
    <header class="bg-purple-800 text-white px-6 py-4 shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <span class="text-2xl">👑</span>
                <div>
                    <h1 class="font-extrabold text-lg leading-tight tracking-tight">Dashboard Manager — Rainbow Roll</h1>
                    <p class="text-xs text-purple-200">Halo, <b>{{ auth()->user()->nama ?? 'Manager' }}</b> • Panel Kontrol & Laporan Bisnis</p>
                </div>
            </div>

            <!-- Navigasi Tab Manager -->
            <div class="flex items-center gap-1.5 bg-purple-950/60 p-1 rounded-xl">
                <button type="button" onclick="switchTab('laporan')" id="tab-laporan" class="px-4 py-1.5 rounded-lg text-xs sm:text-sm font-bold bg-white text-purple-800 shadow-sm transition">
                    📈 Laporan Keuangan
                </button>
                <button type="button" onclick="switchTab('produk')" id="tab-produk" class="px-4 py-1.5 rounded-lg text-xs sm:text-sm font-bold text-purple-100 hover:text-white transition">
                    🍰 Produk & Stok ({{ $barangs->count() }})
                </button>
                <button type="button" onclick="switchTab('preorder')" id="tab-preorder" class="px-4 py-1.5 rounded-lg text-xs sm:text-sm font-bold text-purple-100 hover:text-white transition flex items-center gap-1.5">
                    📦 Monitoring PO
                    @if($poMenunggu > 0)
                        <span class="bg-amber-400 text-slate-900 text-xs px-2 py-0.5 rounded-full font-extrabold">{{ $poMenunggu }}</span>
                    @endif
                </button>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('manager.reviews') }}" class="text-xs font-bold bg-amber-400 hover:bg-amber-300 text-slate-900 px-3.5 py-2 rounded-lg shadow-sm transition">
                    ⭐ Ulasan Pelanggan
                </a>
                <a href="{{ route('home') }}" class="text-xs font-semibold bg-white/15 hover:bg-white/25 px-3 py-2 rounded-lg transition">
                    Lihat Toko
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold bg-red-500 hover:bg-red-600 px-3.5 py-2 rounded-lg shadow-sm transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="bg-emerald-600 text-white text-sm font-semibold px-6 py-3 text-center">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-600 text-white text-sm font-semibold px-6 py-3 text-center">
            ⚠️ {{ $errors->first() }}
        </div>
    @endif

    <!-- KONTEN UTAMA -->
    <main class="flex-1 max-w-7xl w-full mx-auto p-6 space-y-6">

        <!-- KARTU KPI RINGKASAN UTAMA (SELALU TAMPIL DI ATAS) -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pendapatan Hari Ini</p>
                <p class="text-2xl font-extrabold text-purple-700 mt-1">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ now()->format('d M Y') }}</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pendapatan Bulan Ini</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">Bulan {{ now()->translatedFormat('F Y') }}</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Transaksi Lunas</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalTransaksiLunas }} <span class="text-sm font-semibold text-slate-400">transaksi</span></p>
                <p class="text-xs text-slate-500 mt-1">Gabungan POS & Pre-Order</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pre-Order Aktif</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $poMenunggu }} <span class="text-sm font-semibold text-slate-400">pesanan</span></p>
                <p class="text-xs text-slate-500 mt-1">Menunggu diambil pelanggan</p>
            </div>
        </section>

        <!-- TAB 1: LAPORAN KEUANGAN & PRODUK TERLARIS -->
        <section id="view-laporan" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Filter Tanggal & Ringkasan Periode -->
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h2 class="font-extrabold text-base text-slate-900">Filter Laporan Penjualan</h2>
                            <p class="text-xs text-slate-500">Pilih rentang tanggal untuk melihat rincian pemasukan</p>
                        </div>
                        <form action="{{ route('manager.dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
                            <input type="date" name="dari" value="{{ $tanggalMulai }}" class="px-3 py-1.5 border border-slate-300 rounded-xl text-xs font-bold">
                            <span class="text-xs text-slate-400">s/d</span>
                            <input type="date" name="sampai" value="{{ $tanggalAkhir }}" class="px-3 py-1.5 border border-slate-300 rounded-xl text-xs font-bold">
                            <button type="submit" class="px-4 py-1.5 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded-xl transition">
                                Tampilkan
                            </button>
                        </form>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-purple-50 p-3.5 rounded-xl border border-purple-100">
                            <p class="text-[11px] font-bold text-purple-700 uppercase">Total Periode</p>
                            <p class="text-base sm:text-lg font-extrabold text-purple-900 mt-0.5">Rp {{ number_format($totalOmzetFilter, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-emerald-50 p-3.5 rounded-xl border border-emerald-100">
                            <p class="text-[11px] font-bold text-emerald-700 uppercase">💵 Tunai</p>
                            <p class="text-base sm:text-lg font-extrabold text-emerald-900 mt-0.5">Rp {{ number_format($totalTunaiFilter, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-indigo-50 p-3.5 rounded-xl border border-indigo-100">
                            <p class="text-[11px] font-bold text-indigo-700 uppercase">📱 QRIS</p>
                            <p class="text-base sm:text-lg font-extrabold text-indigo-900 mt-0.5">Rp {{ number_format($totalQrisFilter, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Top 5 Produk Terlaris -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                    <h2 class="font-extrabold text-base text-slate-900 border-b border-slate-100 pb-3">🏆 Varian Terlaris</h2>
                    <div class="space-y-2.5">
                        @forelse($produkTerlaris as $index => $item)
                            <div class="flex items-center justify-between text-xs bg-slate-50 p-2.5 rounded-xl">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-6 h-6 rounded-lg bg-purple-700 text-white font-extrabold flex items-center justify-center shrink-0">
                                        {{ $index + 1 }}
                                    </span>
                                    <span class="font-bold text-slate-800 truncate">{{ $item->barang->nama ?? 'Produk Dihapus' }}</span>
                                </div>
                                <span class="font-extrabold text-purple-700 shrink-0 ml-2">{{ $item->total_terjual }} pcs</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-6">Belum ada data penjualan.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Tabel Rincian Transaksi -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-extrabold text-sm text-slate-800">Rincian Transaksi ({{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} – {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }})</h3>
                    <span class="text-xs font-semibold text-slate-500">{{ $laporans->count() }} data ditemukan</span>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase">
                            <th class="py-3.5 px-4">Tanggal</th>
                            <th class="py-3.5 px-4">Kode</th>
                            <th class="py-3.5 px-4">Pelanggan / Kasir</th>
                            <th class="py-3.5 px-4">Item</th>
                            <th class="py-3.5 px-4">Metode</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4">Total</th>
                            <th class="py-3.5 px-4 text-right">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($laporans as $trx)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 text-xs text-slate-500 whitespace-nowrap">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-purple-700 text-xs whitespace-nowrap">{{ $trx->kode_transaksi }}</td>
                            <td class="py-3 px-4 text-xs">
                                <p class="font-bold text-slate-800">{{ $trx->pelanggan->nama ?? 'Walk-in' }}</p>
                                <p class="text-slate-400">Kasir: {{ $trx->kasir->nama ?? '-' }}</p>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                @foreach($trx->details as $d)
                                    <div>• {{ $d->barang->nama ?? 'Produk' }} ({{ $d->qty }}x)</div>
                                @endforeach
                            </td>
                            <td class="py-3 px-4 text-xs font-bold uppercase">{{ $trx->metode_pembayaran }}</td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($trx->status_pembayaran === 'sudah_dibayar')
                                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Lunas</span>
                                @else
                                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-red-100 text-red-700">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-extrabold text-slate-900 whitespace-nowrap">Rp {{ number_format($trx->qty_harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('struk.cetak', $trx->id) }}" target="_blank" class="px-2.5 py-1 bg-slate-100 hover:bg-purple-700 text-slate-700 hover:text-white rounded-lg text-xs font-bold transition">
                                    PDF
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 text-sm">Tidak ada transaksi pada rentang tanggal ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- TAB 2: KELOLA PRODUK & STOK -->
        <section id="view-produk" class="hidden space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Daftar Produk & Manajemen Stok</h2>
                    <p class="text-xs text-slate-500">Tambah varian snack baru, perbarui stok harian, atau atur status Pre-Order</p>
                </div>
                <button type="button" onclick="openModalTambah()" class="px-4 py-2.5 bg-purple-700 hover:bg-purple-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-sm transition">
                    + Tambah Produk Baru
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($barangs as $barang)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="h-40 bg-slate-100 relative overflow-hidden flex items-center justify-center">
                            @if($barang->alamat_gambar)
                                <img src="{{ asset('storage/' . $barang->alamat_gambar) }}" alt="{{ $barang->nama }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-5xl">🍰</span>
                            @endif
                            <span class="absolute top-3 left-3 text-[11px] font-bold px-2.5 py-1 rounded-full {{ $barang->status_po === 'aktif' ? 'bg-emerald-600 text-white' : 'bg-slate-700 text-white' }}">
                                PO: {{ strtoupper($barang->status_po) }}
                            </span>
                            <span class="absolute top-3 right-3 text-[11px] font-extrabold px-2.5 py-1 rounded-full {{ $barang->stok > 5 ? 'bg-white/90 text-slate-800' : 'bg-red-600 text-white' }}">
                                Stok: {{ $barang->stok }}
                            </span>
                        </div>
                        <div class="p-4 space-y-1.5">
                            <h3 class="font-extrabold text-slate-900 text-base">{{ $barang->nama }}</h3>
                            <p class="font-extrabold text-purple-700 text-sm">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-500 line-clamp-2">{{ $barang->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                        </div>
                    </div>

                    <div class="p-4 pt-0 flex gap-2">
                        <button type="button" 
                                onclick="openModalEdit(this)"
                                data-id="{{ $barang->id }}"
                                data-nama="{{ $barang->nama }}"
                                data-harga="{{ $barang->harga_jual }}"
                                data-stok="{{ $barang->stok }}"
                                data-status="{{ $barang->status_po }}"
                                data-deskripsi="{{ $barang->deskripsi }}"
                                class="flex-1 py-2 bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-bold rounded-xl transition">
                            ✏️ Edit / Stok
                        </button>
                        <form action="{{ route('manager.barang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $barang->nama }} secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3.5 py-2 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-bold rounded-xl transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- TAB 3: MONITORING PRE-ORDER -->
        <section id="view-preorder" class="hidden space-y-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Monitoring Pesanan Pre-Order Pelanggan</h2>
                <p class="text-xs text-slate-500">Pantau jadwal produksi dan pengambilan pesanan dari pelanggan</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase">
                            <th class="py-3.5 px-4">Kode</th>
                            <th class="py-3.5 px-4">Pelanggan</th>
                            <th class="py-3.5 px-4">Jadwal Ambil</th>
                            <th class="py-3.5 px-4">Pesanan</th>
                            <th class="py-3.5 px-4">Catatan</th>
                            <th class="py-3.5 px-4">Pembayaran</th>
                            <th class="py-3.5 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($semuaPreOrder as $po)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-4 font-mono font-bold text-purple-700 text-xs">{{ $po->kode_transaksi }}</td>
                            <td class="py-3.5 px-4 font-semibold text-xs">{{ $po->pelanggan->nama ?? 'Pelanggan' }}</td>
                            <td class="py-3.5 px-4 font-bold text-xs text-slate-800">{{ \Carbon\Carbon::parse($po->tanggal_ambil)->format('d M Y') }}</td>
                            <td class="py-3.5 px-4 text-xs">
                                @foreach($po->details as $d)
                                    <div>• {{ $d->barang->nama ?? 'Produk' }} <b>({{ $d->qty }}x)</b></div>
                                @endforeach
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500 max-w-xs">{{ $po->catatan ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-xs">
                                <span class="font-bold px-2.5 py-0.5 rounded-full {{ $po->status_pembayaran === 'sudah_dibayar' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                    {{ $po->status_pembayaran === 'sudah_dibayar' ? 'Lunas' : 'Belum Bayar' }} ({{ strtoupper($po->metode_pembayaran) }})
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                <span class="font-bold px-2.5 py-0.5 rounded-full {{ $po->status_pesanan === 'selesai' ? 'bg-slate-200 text-slate-700' : 'bg-amber-100 text-amber-800' }}">
                                    {{ ucfirst($po->status_pesanan) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 text-sm">Belum ada pesanan Pre-Order.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- MODAL TAMBAH PRODUK -->
    <div id="modal-tambah" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-slate-200">
            <div class="bg-purple-800 text-white px-6 py-4 flex justify-between items-center">
                <h3 class="font-extrabold text-base">🍰 Tambah Varian Produk Baru</h3>
                <button type="button" onclick="closeModalTambah()" class="w-7 h-7 rounded-full bg-white/15 hover:bg-white/25 text-xs font-bold">✕</button>
            </div>
            <form action="{{ route('manager.barang.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Produk *</label>
                    <input type="text" name="nama" required placeholder="Contoh: Rainbow Snack Roll Matcha" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp) *</label>
                        <input type="number" name="harga_jual" required min="0" placeholder="18000" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stok Awal *</label>
                        <input type="number" name="stok" required min="0" value="50" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Katalog Pre-Order *</label>
                    <select name="status_po" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                        <option value="aktif">Aktif (Tampil di Web Pelanggan)</option>
                        <option value="nonaktif">Nonaktif (Disembunyikan)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Foto Produk (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="2" placeholder="Penjelasan rasa dan tekstur produk..." class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm"></textarea>
                </div>
                <div class="pt-2 flex gap-2">
                    <button type="button" onclick="closeModalTambah()" class="w-1/3 py-2.5 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Batal</button>
                    <button type="submit" class="w-2/3 py-2.5 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded-xl">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PRODUK & STOK -->
    <div id="modal-edit" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-slate-200">
            <div class="bg-amber-500 text-white px-6 py-4 flex justify-between items-center">
                <h3 class="font-extrabold text-base">✏️ Edit Produk & Update Stok</h3>
                <button type="button" onclick="closeModalEdit()" class="w-7 h-7 rounded-full bg-white/20 hover:bg-white/30 text-xs font-bold">✕</button>
            </div>
            <form id="form-edit-barang" method="POST" enctype="multipart/form-data" class="p-6 space-y-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Produk *</label>
                    <input type="text" name="nama" id="edit-nama" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp) *</label>
                        <input type="number" name="harga_jual" id="edit-harga" required min="0" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Stok *</label>
                        <input type="number" name="stok" id="edit-stok" required min="0" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm font-bold text-purple-700">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Katalog Pre-Order *</label>
                    <select name="status_po" id="edit-status" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                        <option value="aktif">Aktif (Tampil di Web Pelanggan)</option>
                        <option value="nonaktif">Nonaktif (Disembunyikan)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto Produk (Biarkan kosong jika tidak diganti)</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-800">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Produk</label>
                    <textarea name="deskripsi" id="edit-deskripsi" rows="2" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm"></textarea>
                </div>
                <div class="pt-2 flex gap-2">
                    <button type="button" onclick="closeModalEdit()" class="w-1/3 py-2.5 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Batal</button>
                    <button type="submit" class="w-2/3 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            const tabs = ['laporan', 'produk', 'preorder'];
            const activeClass = 'px-4 py-1.5 rounded-lg text-xs sm:text-sm font-bold bg-white text-purple-800 shadow-sm transition flex items-center gap-1.5';
            const inactiveClass = 'px-4 py-1.5 rounded-lg text-xs sm:text-sm font-bold text-purple-100 hover:text-white transition flex items-center gap-1.5';

            tabs.forEach(t => {
                const isSelected = t === tab;
                document.getElementById('view-' + t).classList.toggle('hidden', !isSelected);
                document.getElementById('tab-' + t).className = isSelected ? activeClass : inactiveClass;
            });
        }

        function openModalTambah() {
            document.getElementById('modal-tambah').classList.remove('hidden');
        }
        function closeModalTambah() {
            document.getElementById('modal-tambah').classList.add('hidden');
        }

        function openModalEdit(btn) {
            const id = btn.dataset.id;
            document.getElementById('form-edit-barang').action = `/manager/barang/${id}`;
            document.getElementById('edit-nama').value = btn.dataset.nama;
            document.getElementById('edit-harga').value = btn.dataset.harga;
            document.getElementById('edit-stok').value = btn.dataset.stok;
            document.getElementById('edit-status').value = btn.dataset.status;
            document.getElementById('edit-deskripsi').value = btn.dataset.deskripsi || '';
            document.getElementById('modal-edit').classList.remove('hidden');
        }
        function closeModalEdit() {
            document.getElementById('modal-edit').classList.add('hidden');
        }
    </script>
</body>
</html>