<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rainbow Roll Snack - Pre-Order</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .perspective { perspective: 1000px; }
        .flip-card-inner {
            transition: transform 0.6s ease;
            transform-style: preserve-3d;
        }
        .flipped .flip-card-inner { transform: rotateY(180deg); }
        .flip-card-front, .flip-card-back {
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        .flip-card-back { transform: rotateY(180deg); }

        .unified-melt-3d {
            filter: url(#unified-3d-filter);
        }

        @media print {
            body * { visibility: hidden; }
            #area-struk-digital, #area-struk-digital * { visibility: visible; }
            #area-struk-digital {
                position: fixed;
                left: 0;
                top: 0;
                width: 100%;
                border: none;
            }
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased overflow-x-hidden">

    <!-- FILTER SVG 3D HALUS -->
    <svg width="0" height="0" style="position: absolute;">
        <defs>
            <filter id="unified-3d-filter" x="-5%" y="-5%" width="110%" height="115%">
                <feGaussianBlur in="SourceAlpha" stdDeviation="9" result="blur"/>
                <feSpecularLighting in="blur" surfaceScale="5" specularConstant="0.45" specularExponent="20" lighting-color="#ffffff" result="specOut">
                    <feDistantLight azimuth="90" elevation="58"/>
                </feSpecularLighting>
                <feComposite in="specOut" in2="SourceAlpha" operator="in" result="specOut"/>
                <feComposite in="SourceGraphic" in2="specOut" operator="arithmetic" k1="0" k2="1" k3="0.65" k4="0" result="litPaint"/>
                <feDropShadow dx="0" dy="10" stdDeviation="8" flood-color="#4c1d95" flood-opacity="0.20"/>
            </filter>
        </defs>
    </svg>

    <!-- TOAST NOTIFIKASI MELAYANG -->
    <div id="toast-notif" class="fixed bottom-6 right-6 z-50 hidden items-center gap-2.5 bg-slate-900 text-white text-sm font-semibold px-4 py-3 rounded-xl shadow-xl border border-white/10 transition-all">
        <span id="toast-icon">✅</span>
        <span id="toast-text">Produk ditambahkan!</span>
    </div>

    <!-- POPUP MODAL KONFIRMASI CHECKOUT + STRUK DIGITAL LANGSUNG -->
    @if(session('checkout_success') && session('transaksi_id'))
        @php
            $strukTrx = \App\Models\Transaksi::with(['details.barang', 'pelanggan'])->find(session('transaksi_id'));
        @endphp
        @if($strukTrx)
        <div id="modal-sukses-checkout" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/65 backdrop-blur-sm p-4 overflow-y-auto">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4 my-auto">
                
                <!-- Header Status -->
                <div class="text-center space-y-1">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-2xl mx-auto">
                        ✓
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900">Pesanan Pre-Order Berhasil!</h3>
                    <p class="text-xs text-slate-500">Tunjukkan struk ini kepada kasir saat pengambilan di toko</p>
                </div>

                <!-- KARTU STRUK DIGITAL -->
                <div id="area-struk-digital" class="bg-slate-50 border-2 border-dashed border-slate-300 rounded-2xl p-4 font-mono text-xs text-slate-800 space-y-3">
                    <div class="text-center border-b border-dashed border-slate-300 pb-2.5">
                        <p class="font-extrabold text-sm text-purple-700 tracking-tight">🌈 RAINBOW ROLL SNACK</p>
                        <p class="text-[11px] text-slate-500">Bukti Pemesanan Pre-Order</p>
                    </div>

                    <div class="space-y-1 text-[11px]">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Kode Transaksi</span>
                            <span class="font-bold text-slate-900">{{ $strukTrx->kode_transaksi }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Pelanggan</span>
                            <span class="font-bold">{{ $strukTrx->pelanggan->nama ?? auth()->user()->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Tgl Ambil</span>
                            <span class="font-bold text-purple-700">{{ \Carbon\Carbon::parse($strukTrx->tanggal_ambil)->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Metode Bayar</span>
                            <span class="font-bold uppercase">{{ $strukTrx->metode_pembayaran }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Status Bayar</span>
                            <span class="font-bold {{ $strukTrx->status_pembayaran === 'sudah_dibayar' ? 'text-emerald-600' : 'text-amber-600' }}">
                                {{ $strukTrx->status_pembayaran === 'sudah_dibayar' ? 'LUNAS' : 'BAYAR DI TOKO' }}
                            </span>
                        </div>
                    </div>

                    <!-- Rincian Item -->
                    <div class="border-t border-b border-dashed border-slate-300 py-2.5 space-y-1.5">
                        @foreach($strukTrx->details as $detail)
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <p class="font-bold text-slate-800">{{ $detail->barang->nama ?? 'Produk' }}</p>
                                <p class="text-[11px] text-slate-500">{{ $detail->qty }} x Rp {{ number_format($detail->subtotal_harga / max($detail->qty, 1), 0, ',', '.') }}</p>
                            </div>
                            <span class="font-bold shrink-0">Rp {{ number_format($detail->subtotal_harga, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Total -->
                    <div class="flex justify-between items-center text-sm font-extrabold pt-0.5">
                        <span>TOTAL</span>
                        <span class="text-purple-700">Rp {{ number_format($strukTrx->qty_harga, 0, ',', '.') }}</span>
                    </div>

                    @if($strukTrx->catatan)
                    <div class="text-[11px] text-slate-500 bg-white p-2 rounded-lg border border-slate-200">
                        <b>Catatan:</b> {{ $strukTrx->catatan }}
                    </div>
                    @endif
                </div>

                <!-- Tombol Aksi -->
                <div class="flex gap-2 pt-1">
                    <button type="button" onclick="window.print()" class="w-1/2 py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                        🖨️ Cetak / Simpan
                    </button>
                    <button type="button" onclick="document.getElementById('modal-sukses-checkout').remove()" class="w-1/2 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                        Selesai & Tutup
                    </button>
                </div>
            </div>
        </div>
        @endif
    @endif

    <!-- POPUP MODAL CHECKOUT PRE-ORDER -->
    @auth
        @if(auth()->user()->role === 'pelanggan')
        <div id="checkout-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-slate-200">
                <!-- Header Modal -->
                <div class="bg-purple-700 text-white px-6 py-4 flex justify-between items-center">
                    <div>
                        <h3 class="font-extrabold text-lg">🧾 Checkout Pre-Order</h3>
                        <p class="text-xs text-purple-200">Lengkapi jadwal pengambilan & metode pembayaran</p>
                    </div>
                    <button type="button" onclick="closeCheckoutModal()" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center font-bold text-sm transition">
                        ✕
                    </button>
                </div>

                <!-- Form Checkout -->
                <form action="{{ route('checkout') }}" method="POST" class="p-6 space-y-4">
                    @csrf

                    <!-- Ringkasan Pesanan di dalam Modal -->
                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-2">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Ringkasan Pesanan</p>
                        <div id="modal-checkout-items" class="max-h-36 overflow-y-auto divide-y divide-slate-200/70 text-sm">
                            <!-- Diisi otomatis via JS -->
                        </div>
                        <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
                            <span class="font-bold text-slate-700 text-sm">Total Bayar</span>
                            <span id="modal-checkout-total" class="font-extrabold text-lg text-purple-700">Rp 0</span>
                        </div>
                    </div>

                    <!-- Tanggal Ambil (Minimal H+1 / Besok) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Pengambilan di Toko (Minimal Besok) *</label>
                        <input type="date" name="tanggal_ambil" 
                               min="{{ now()->addDay()->toDateString() }}" 
                               value="{{ now()->addDay()->toDateString() }}" 
                               required
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Metode Pembayaran *</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="tunai" checked class="peer hidden">
                                <div class="p-3 rounded-xl border-2 border-slate-200 peer-checked:border-purple-600 peer-checked:bg-purple-50 transition text-center">
                                    <div class="text-lg">💵</div>
                                    <div class="text-xs font-extrabold text-slate-800 mt-0.5">Tunai di Toko</div>
                                    <div class="text-[11px] text-slate-500">Bayar saat ambil</div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="qris" class="peer hidden">
                                <div class="p-3 rounded-xl border-2 border-slate-200 peer-checked:border-purple-600 peer-checked:bg-purple-50 transition text-center">
                                    <div class="text-lg">📱</div>
                                    <div class="text-xs font-extrabold text-slate-800 mt-0.5">QRIS Instan</div>
                                    <div class="text-[11px] text-slate-500">Scan & bayar sekarang</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Pesanan (Opsional)</label>
                        <textarea name="catatan" rows="2" placeholder="Contoh: Ambil jam 3 sore, atau tolong dipisah kotaknya..."
                                  class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                    </div>

                    @if($errors->any())
                        <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-600 font-semibold">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Tombol Submit -->
                    <div class="pt-2 flex gap-2">
                        <button type="button" onclick="closeCheckoutModal()" class="w-1/3 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" class="w-2/3 py-3 bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-sm rounded-xl shadow-md transition">
                            Konfirmasi Pesanan ✓
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    @endauth

    <!-- NAVBAR GLASSMORPHISM -->
    <nav id="main-navbar" class="fixed top-0 left-0 right-0 z-40 transition-all duration-300 px-6 py-4 bg-white/20 backdrop-blur-lg">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a id="nav-brand" href="#home" class="font-extrabold text-xl text-white flex items-center gap-2 tracking-tight drop-shadow transition-colors duration-300">
                🌈 Rainbow Roll
            </a>

            <!-- MENU TENGAH -->
            <div id="nav-links" class="hidden md:flex items-center gap-8 font-bold text-sm uppercase tracking-wider text-white drop-shadow-sm transition-colors duration-300">
                <a href="#home" class="hover:text-amber-300 transition">Home</a>
                <a href="#produk" class="hover:text-amber-300 transition">Produk</a>
                <a href="#review" class="hover:text-amber-300 transition">Review</a>
            </div>

            <!-- IKON KERANJANG DROPDOWN & TOMBOL AKUN -->
            <div class="flex items-center gap-3">
                @guest
                    <a href="{{ route('login') }}" 
                       onclick="alert('Silakan masuk atau daftar akun terlebih dahulu untuk melihat keranjang & memesan!')" 
                       title="Keranjang Belanja"
                       class="relative p-2 text-white hover:text-amber-300 transition nav-cart-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </a>

                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-purple-700 bg-white/90 hover:bg-white rounded-lg shadow-sm transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-white bg-purple-950/75 hover:bg-purple-950 border border-white/25 rounded-lg shadow-sm transition">
                        Daftar
                    </a>
                @else
                    @if(auth()->user()->role === 'pelanggan')
                        @php 
                            $sessionCart = session('keranjang', []); 
                            $totalQty = collect($sessionCart)->sum('qty');
                            $initTotal = collect($sessionCart)->sum(fn($i) => $i['harga'] * $i['qty']);
                        @endphp
                        <!-- WRAPPER IKON + DROPDOWN KERANJANG -->
                        <div class="relative" id="cart-dropdown-wrapper">
                            <button type="button" 
                                    onclick="toggleCartDropdown()" 
                                    title="Keranjang Belanja"
                                    class="relative p-2 text-white hover:text-amber-300 transition nav-cart-icon focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span id="cart-badge" class="{{ $totalQty > 0 ? '' : 'hidden' }} absolute -top-0.5 -right-0.5 bg-amber-400 text-slate-900 text-[11px] w-5 h-5 flex items-center justify-center rounded-full font-extrabold shadow">
                                    {{ $totalQty }}
                                </span>
                            </button>

                            <!-- PANEL DROPDOWN LIST PESANAN -->
                            <div id="cart-dropdown" class="hidden absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 text-slate-800 overflow-hidden z-50">
                                <div class="px-4 py-3 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                                    <span class="font-extrabold text-sm text-slate-800">🛒 Keranjang Pre-Order</span>
                                    <span id="dropdown-count-label" class="text-xs font-semibold text-purple-600">{{ $totalQty }} item</span>
                                </div>

                                <!-- Daftar Item dengan Kontrol - + -->
                                <div id="dropdown-cart-items" class="max-h-72 overflow-y-auto divide-y divide-slate-100 px-4">
                                    @forelse($sessionCart as $id => $item)
                                        <div class="py-3 flex justify-between items-center gap-3 text-sm">
                                            <div class="flex-1 min-w-0">
                                                <p class="font-bold text-slate-800 leading-snug truncate">{{ $item['nama'] }}</p>
                                                <p class="text-xs text-purple-600 font-semibold mt-0.5">
                                                    Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                                                    <span class="text-slate-400 font-normal">(@ Rp {{ number_format($item['harga'], 0, ',', '.') }})</span>
                                                </p>
                                            </div>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <button type="button" 
                                                        onclick="ubahQtyKeranjang('{{ $id }}', 'kurang', event)" 
                                                        title="Kurangi jumlah"
                                                        class="w-7 h-7 flex items-center justify-center bg-slate-100 hover:bg-red-100 text-slate-700 hover:text-red-600 rounded-lg font-extrabold text-sm transition">
                                                    −
                                                </button>
                                                <span class="w-6 text-center text-xs font-extrabold text-slate-800">{{ $item['qty'] }}</span>
                                                <button type="button" 
                                                        onclick="ubahQtyKeranjang('{{ $id }}', 'tambah', event)" 
                                                        title="Tambah jumlah"
                                                        class="w-7 h-7 flex items-center justify-center bg-purple-100 hover:bg-purple-600 text-purple-700 hover:text-white rounded-lg font-extrabold text-sm transition">
                                                    +
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-8 text-center text-slate-400 text-xs">
                                            Keranjang masih kosong.<br>Klik <b>+ Tambah</b> pada produk di bawah.
                                        </div>
                                    @endforelse
                                </div>

                                <!-- Footer Dropdown (Total & Tombol Buka Popup Checkout) -->
                                <div id="dropdown-cart-footer" class="{{ $totalQty > 0 ? '' : 'hidden' }} p-4 bg-slate-50 border-t border-slate-200 space-y-3">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="font-semibold text-slate-600">Total Sementara</span>
                                        <span id="dropdown-total" class="font-extrabold text-purple-700">Rp {{ number_format($initTotal, 0, ',', '.') }}</span>
                                    </div>
                                    <button type="button" onclick="openCheckoutModal()" class="w-full py-2.5 text-center bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                        Lanjut ke Checkout →
                                    </button>
                                </div>
                            </div>
                        </div>
                    @elseif(auth()->user()->role === 'kasir')
                        <a href="{{ route('kasir.pesanan.index') }}" class="px-3.5 py-2 text-xs sm:text-sm font-bold text-purple-800 bg-amber-300 hover:bg-amber-400 rounded-lg shadow-sm transition flex items-center gap-1.5">
                            ← Halaman Kasir
                        </a>
                    @elseif(auth()->user()->role === 'manager')
                        <a href="{{ route('manager.dashboard') }}" class="px-3.5 py-2 text-xs sm:text-sm font-bold text-purple-800 bg-amber-300 hover:bg-amber-400 rounded-lg shadow-sm transition flex items-center gap-1.5">
                            ← Dashboard Manager
                        </a>
                    @endif

                    <span id="nav-user" class="text-sm text-white hidden sm:inline transition-colors duration-300">Halo, <b>{{ auth()->user()->nama }}</b></span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-semibold text-red-600 bg-white/90 hover:bg-white rounded-lg transition">
                            Keluar
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <!-- HERO + LELEHAN MENYATU DALAM SATU BENTUK TUNGGAL -->
    <section id="home" class="relative w-full pb-36 sm:pb-48 md:pb-56">
        <div class="unified-melt-3d absolute inset-0 w-full h-full pointer-events-none z-0">
            <svg viewBox="0 0 1440 900" preserveAspectRatio="none" class="w-full h-full block">
                <path fill="#7c3aed" d="
                    M-40,-40 
                    L1480,-40 
                    L1480,710 
                    C1415,710 1395,815 1365,815 
                    C1335,815 1320,700 1285,700 
                    C1250,700 1235,855 1200,855 
                    C1165,855 1155,725 1115,725 
                    C1075,725 1065,790 1035,790 
                    C1005,790 990,695 950,695 
                    C910,695 895,880 855,880 
                    C815,880 805,730 765,730 
                    C725,730 710,825 675,825 
                    C640,825 625,700 585,700 
                    C545,700 530,895 490,895 
                    C450,895 435,730 395,730 
                    C355,730 340,830 305,830 
                    C270,830 255,705 215,705 
                    C175,705 160,860 125,860 
                    C90,860 75,720 35,720 
                    C15,720 -10,765 -40,765 
                    Z" />
            </svg>
        </div>

        <div class="relative z-10 min-h-[75vh] flex flex-col items-center justify-center max-w-4xl mx-auto px-6 text-center text-white space-y-6 pt-28">
            <span class="inline-block bg-white/20 backdrop-blur-md border border-white/30 text-white text-xs font-bold px-4 py-1.5 rounded-full tracking-wide">
                📦 KHUSUS PRE-ORDER (MINIMAL H+1)
            </span>
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight leading-tight">
                Rainbow Roll Snack
            </h1>
            <p class="text-lg sm:text-xl text-purple-100 max-w-2xl mx-auto font-normal">
                Snack bolu gulung warna-warni yang renyah, lezat, dan manis. Pesan lebih dulu secara online, ambil di toko sesuai tanggal pilihanmu.
            </p>
            <div class="pt-4">
                <a href="#produk" class="inline-flex items-center gap-2 px-7 py-3.5 bg-white text-purple-700 hover:bg-purple-50 font-bold rounded-xl shadow-lg transition">
                    Lihat Menu Pre-Order ↓
                </a>
            </div>
        </div>
    </section>

    <!-- KATALOG PRODUK -->
    <section id="produk" class="relative max-w-4xl mx-auto pt-4 pb-20 px-6 bg-white">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-slate-900">Daftar Produk</h2>
            <p class="text-slate-500 text-sm mt-2">Tekan pada kartu produk untuk membalik kartu dan melihat penjelasan detail</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach ($barangs as $barang)
            <div class="flex flex-col">
                <div onclick="this.classList.toggle('flipped')" class="perspective h-80 w-full cursor-pointer">
                    <div class="flip-card-inner relative w-full h-full">
                        <!-- SISI DEPAN -->
                        <div class="flip-card-front absolute w-full h-full bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden flex flex-col justify-between p-4 hover:shadow-lg transition">
                            <div class="h-44 bg-slate-100 rounded-xl overflow-hidden flex items-center justify-center">
                                @if($barang->alamat_gambar)
                                    <img src="{{ asset('storage/' . $barang->alamat_gambar) }}" alt="{{ $barang->nama }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-5xl">🍰</span>
                                @endif
                            </div>
                            <div class="pt-3">
                                <div class="flex justify-between items-start gap-2">
                                    <h3 class="font-bold text-lg text-slate-800 leading-snug">{{ $barang->nama }}</h3>
                                    <span class="shrink-0 text-xs bg-emerald-100 text-emerald-700 font-semibold px-2.5 py-0.5 rounded-full">
                                        Stok: {{ $barang->stok }}
                                    </span>
                                </div>
                                <p class="text-purple-600 font-extrabold mt-1">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</p>
                                <p class="text-xs text-slate-400 mt-1">↻ Klik kartu untuk deskripsi</p>
                            </div>
                        </div>

                        <!-- SISI BELAKANG -->
                        <div class="flip-card-back absolute w-full h-full bg-gradient-to-br from-purple-700 to-indigo-800 text-white rounded-2xl shadow-md p-6 flex flex-col justify-center items-center text-center">
                            <h4 class="font-bold text-xl mb-3">{{ $barang->nama }}</h4>
                            <p class="text-sm text-purple-100 leading-relaxed">{{ $barang->deskripsi }}</p>
                            <span class="mt-6 text-xs bg-white/20 px-3 py-1 rounded-full">Klik lagi untuk kembali</span>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL TAMBAH -->
                <div class="mt-3">
                    @auth
                        @if(auth()->user()->role === 'pelanggan')
                            <button type="button"
                                    onclick="tambahKeKeranjang(this)"
                                    data-url="{{ route('keranjang.tambah', $barang->id) }}"
                                    class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 active:scale-95 text-white font-semibold rounded-xl shadow-sm transition">
                                + Tambah
                            </button>
                        @else
                            <a href="{{ auth()->user()->role === 'kasir' ? route('kasir.pesanan.index') : route('manager.dashboard') }}" 
                               class="block w-full text-center py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold rounded-xl transition text-sm">
                                Mode Pratinjau ({{ ucfirst(auth()->user()->role) }})
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" 
                            onclick="return confirm('Anda harus masuk atau membuat akun terlebih dahulu untuk memesan produk. Lanjutkan ke halaman Masuk?')"
                            class="block w-full text-center py-2.5 bg-slate-800 hover:bg-purple-600 text-white font-semibold rounded-xl shadow-sm transition">
                            + Tambah
                        </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- SECTION REVIEW PELANGGAN -->
    <section id="review" class="bg-slate-50 py-16 px-6 border-t border-slate-200">
        <div class="max-w-5xl mx-auto space-y-10">
            <div class="text-center">
                <h2 class="text-2xl font-extrabold text-slate-900">Ulasan Pelanggan</h2>
                <p class="text-slate-500 text-sm mt-1">Apa kata pelanggan yang sudah menikmati Rainbow Roll Snack</p>
            </div>

            @php
                $daftarReview = \App\Models\Review::with(['user', 'transaksi.details.barang'])->latest()->take(6)->get();
            @endphp

            <div class="grid md:grid-cols-3 gap-6 text-left">
                @forelse($daftarReview as $rev)
                <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <div class="text-amber-400 text-sm">
                                {{ str_repeat('★', $rev->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - $rev->rating) }}</span>
                            </div>
                            <span class="text-[11px] text-slate-400">{{ $rev->created_at->diffForHumans() }}</span>
                        </div>

                        <!-- Badge Menu yang Dibeli -->
                        @if($rev->transaksi && $rev->transaksi->details->count() > 0)
                            <div class="flex flex-wrap gap-1">
                                @foreach($rev->transaksi->details as $det)
                                    <span class="inline-block text-[11px] font-semibold bg-purple-50 text-purple-700 border border-purple-100 px-2 py-0.5 rounded-md">
                                        🍰 {{ $det->barang->nama ?? 'Menu' }} ({{ $det->qty }}x)
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        @if($rev->komentar)
                            <p class="text-sm text-slate-600 leading-relaxed">"{{ $rev->komentar }}"</p>
                        @else
                            <p class="text-xs italic text-slate-400">Memberikan rating {{ $rev->rating }} bintang.</p>
                        @endif
                    </div>

                    <p class="font-bold text-xs text-purple-700 pt-2 border-t border-slate-100">— {{ $rev->user->nama ?? 'Pelanggan' }}</p>
                </div>
                @empty
                <div class="md:col-span-3 text-center text-sm text-slate-400 py-6">
                    Belum ada ulasan pelanggan. Jadilah yang pertama memberikan ulasan!
                </div>
                @endforelse
            </div>

            <!-- Form Tulis Ulasan (Muncul jika Pelanggan Login & Sudah Pernah Pesan) -->
            @auth
                @if(auth()->user()->role === 'pelanggan')
                    @php
                        // Cek pesanan terakhir pelanggan (sesuaikan 'id_pelanggan' jika kolom di DB bernama 'user_id')
                        $pesananTerakhir = \App\Models\Transaksi::with('details.barang')
                            ->where('id_pelanggan', auth()->id())
                            ->latest()
                            ->first();
                    @endphp

                    @if($pesananTerakhir)
                    <div class="max-w-xl mx-auto bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div>
                            <h3 class="font-extrabold text-base text-slate-900">✍️ Nilai Pesanan Terakhir Anda</h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Pesanan <strong class="text-purple-700">{{ $pesananTerakhir->kode_transaksi }}</strong>:
                                {{ $pesananTerakhir->details->map(fn($d) => ($d->barang->nama ?? 'Menu') . ' (' . $d->qty . 'x)')->join(', ') }}
                            </p>
                        </div>

                        <form action="{{ route('review.store') }}" method="POST" class="space-y-3">
                            @csrf
                            <input type="hidden" name="transaksi_id" value="{{ $pesananTerakhir->id }}">

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Rating Kepuasan *</label>
                                <select name="rating" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm font-semibold bg-white">
                                    <option value="5">★★★★★ (5 - Sangat Puas)</option>
                                    <option value="4">★★★★☆ (4 - Puas)</option>
                                    <option value="3">★★★☆☆ (3 - Cukup)</option>
                                    <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                    <option value="1">★☆☆☆☆ (1 - Tidak Puas)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kritik & Saran <span class="font-normal text-slate-400">(Opsional — boleh dikosongkan)</span></label>
                                <textarea name="komentar" rows="3" placeholder="Tulis kritik/saran atau biarkan kosong jika hanya ingin memberi bintang..."
                                          class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                            </div>

                            <button type="submit" class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                Kirim Penilaian
                            </button>
                        </form>
                    </div>
                    @endif
                @endif
            @endauth
        </div>
    </section>

<!-- FOOTER LENGKAP -->
    <footer class="bg-slate-900 text-slate-300 pt-16 pb-10 border-t border-slate-800">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
            
            <!-- Kolom 1: Brand & Sosial Media -->
            <div class="space-y-4">
                <a href="#home" class="font-extrabold text-2xl text-white flex items-center gap-2 tracking-tight">
                    🌈 Rainbow Roll
                </a>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Camilan bolu gulung renyah aneka rasa dengan isian lumer pilihan. Diproduksi segar setiap hari berdasarkan pesanan Pre-Order Anda.
                </p>
                <!-- Ikon Sosial Media -->
                <div class="flex items-center gap-3 pt-1">
                    <a href="https://instagram.com" target="_blank" rel="noopener" title="Instagram Rainbow Roll"
                        class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-gradient-to-tr hover:from-amber-500 hover:via-pink-500 hover:to-purple-600 text-white flex items-center justify-center transition shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" title="WhatsApp Admin"
                        class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-emerald-600 text-white flex items-center justify-center transition shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                        </svg>
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener" title="TikTok Rainbow Roll"
                        class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-purple-600 text-white flex items-center justify-center transition shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Kolom 2: Navigasi & Panduan PO -->
            <div class="space-y-3">
                <h3 class="font-bold text-white text-sm uppercase tracking-wider">Navigasi Cepat</h3>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li><a href="#home" class="hover:text-amber-300 transition">Beranda</a></li>
                    <li><a href="#produk" class="hover:text-amber-300 transition">Katalog Menu Pre-Order</a></li>
                    <li><a href="#review" class="hover:text-amber-300 transition">Ulasan Pelanggan</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-amber-300 transition">Masuk / Daftar Akun</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Kontak & Jam Operasional -->
            <div class="space-y-3">
                <h3 class="font-bold text-white text-sm uppercase tracking-wider">Kontak & Jam Buka</h3>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li class="flex items-start gap-2.5">
                        <span class="text-purple-400 mt-0.5">📍</span>
                        <span>Jl. Merdeka No. 45, Kepanjenkidul, Kota Blitar, Jawa Timur 66111</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="text-emerald-400">📞</span>
                        <span>0812-3456-7890 (WhatsApp)</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="text-amber-400">⏰</span>
                        <span>Senin – Minggu: 08.00 – 20.00 WIB</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="text-pink-400">✉️</span>
                        <span>halo@rainbowrollsnack.id</span>
                    </li>
                </ul>
            </div>

            <!-- Kolom 4: Lokasi Google Maps -->
            <div class="space-y-3">
                <h3 class="font-bold text-white text-sm uppercase tracking-wider">Lokasi Pengambilan Toko</h3>
                <div class="rounded-2xl overflow-hidden border border-slate-700 shadow-md h-40 bg-slate-800">
                    <iframe 
                        src="https://maps.google.com/maps?q=Alun%20Alun%20Kota%20Blitar&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                        class="w-full h-full border-0" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta Lokasi Toko Rainbow Roll Snack">
                    </iframe>
                </div>
                <a href="https://maps.google.com/?q=Alun+Alun+Kota+Blitar" target="_blank" rel="noopener" 
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 hover:text-amber-200 transition">
                    Buka di Google Maps ↗
                </a>
            </div>

        </div>

        <!-- Baris Hak Cipta -->
        <div class="max-w-6xl mx-auto px-6 pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">
            <p>© 2026 <strong class="text-slate-300">Rainbow Roll Snack</strong>. All rights reserved.</p>
            <p>Sistem Aplikasi Kasir-POS & Pre-Order Online</p>
        </div>
    </footer>

    <!-- SCRIPT NAVBAR SCROLL, DROPDOWN KERANJANG, UBAH QTY & MODAL CHECKOUT -->
    <script>
        let currentCartData = JSON.parse(`{!! json_encode(session('keranjang', [])) !!}`);

        const navbar = document.getElementById('main-navbar');
        const navBrand = document.getElementById('nav-brand');
        const navLinks = document.getElementById('nav-links');
        const navUser = document.getElementById('nav-user');
        const cartIcons = document.querySelectorAll('.nav-cart-icon');
        const heroSection = document.getElementById('home');

        function updateNavbarColor() {
            const threshold = heroSection ? heroSection.offsetHeight * 0.75 : 400;

            if (window.scrollY > threshold) {
                navbar.classList.remove('bg-white/20');
                navbar.classList.add('bg-white/80', 'shadow-sm');

                navBrand.classList.remove('text-white', 'drop-shadow');
                navBrand.classList.add('text-purple-700');

                navLinks.classList.remove('text-white', 'drop-shadow-sm');
                navLinks.classList.add('text-slate-800');

                cartIcons.forEach(icon => {
                    icon.classList.remove('text-white');
                    icon.classList.add('text-purple-700');
                });

                if (navUser) {
                    navUser.classList.remove('text-white');
                    navUser.classList.add('text-slate-800');
                }
            } else {
                navbar.classList.add('bg-white/20');
                navbar.classList.remove('bg-white/80', 'shadow-sm');

                navBrand.classList.add('text-white', 'drop-shadow');
                navBrand.classList.remove('text-purple-700');

                navLinks.classList.add('text-white', 'drop-shadow-sm');
                navLinks.classList.remove('text-slate-800');

                cartIcons.forEach(icon => {
                    icon.classList.add('text-white');
                    icon.classList.remove('text-purple-700');
                });

                if (navUser) {
                    navUser.classList.add('text-white');
                    navUser.classList.remove('text-slate-800');
                }
            }
        }

        window.addEventListener('scroll', updateNavbarColor, { passive: true });
        window.addEventListener('load', updateNavbarColor);

        function toggleCartDropdown() {
            const dropdown = document.getElementById('cart-dropdown');
            if (dropdown) dropdown.classList.toggle('hidden');
        }

        document.addEventListener('click', function (e) {
            const wrapper = document.getElementById('cart-dropdown-wrapper');
            const dropdown = document.getElementById('cart-dropdown');
            if (wrapper && dropdown && !wrapper.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        function openCheckoutModal() {
            const dropdown = document.getElementById('cart-dropdown');
            if (dropdown) dropdown.classList.add('hidden');

            const modalItems = document.getElementById('modal-checkout-items');
            const modalTotal = document.getElementById('modal-checkout-total');
            const items = Object.values(currentCartData || {});

            if (items.length === 0) {
                showToast('Keranjang belanja masih kosong.', true);
                return;
            }

            let html = '';
            let total = 0;

            items.forEach(item => {
                const subtotal = Number(item.harga) * Number(item.qty);
                total += subtotal;
                html += `
                    <div class="py-2 flex justify-between items-center text-xs">
                        <span class="font-semibold text-slate-700">${item.nama} <b class="text-purple-600">(${item.qty}x)</b></span>
                        <span class="font-bold text-slate-800">Rp ${subtotal.toLocaleString('id-ID')}</span>
                    </div>
                `;
            });

            modalItems.innerHTML = html;
            modalTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');

            document.getElementById('checkout-modal').classList.remove('hidden');
        }

        function closeCheckoutModal() {
            document.getElementById('checkout-modal').classList.add('hidden');
        }

        let toastTimer;
        function showToast(pesan, isError = false) {
            const toast = document.getElementById('toast-notif');
            document.getElementById('toast-icon').innerText = isError ? '⚠️' : '✅';
            document.getElementById('toast-text').innerText = pesan;
            toast.classList.remove('hidden');
            toast.classList.add('flex');

            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 2500);
        }

        async function tambahKeKeranjang(btn) {
            const url = btn.dataset.url;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const originalText = btn.innerText;

            btn.disabled = true;
            btn.innerText = 'Menambahkan...';

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    showToast(data.message || 'Gagal menambahkan produk', true);
                    return;
                }

                currentCartData = data.keranjang;
                renderDropdownCart(data.keranjang, data.count);
                showToast(data.message);
            } catch (err) {
                showToast('Terjadi kesalahan koneksi.', true);
            } finally {
                btn.disabled = false;
                btn.innerText = originalText;
            }
        }

        async function ubahQtyKeranjang(id, action, event) {
            if (event) event.stopPropagation();
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch(`/keranjang/update/${id}`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ action: action })
                });

                const data = await response.json();

                if (!response.ok) {
                    showToast(data.message || 'Gagal memperbarui jumlah', true);
                    return;
                }

                currentCartData = data.keranjang;
                renderDropdownCart(data.keranjang, data.count);
            } catch (err) {
                showToast('Terjadi kesalahan koneksi.', true);
            }
        }

        function renderDropdownCart(keranjangObj, count) {
            const badge = document.getElementById('cart-badge');
            const countLabel = document.getElementById('dropdown-count-label');
            const itemsContainer = document.getElementById('dropdown-cart-items');
            const footer = document.getElementById('dropdown-cart-footer');
            const totalEl = document.getElementById('dropdown-total');

            if (badge) {
                badge.innerText = count;
                badge.classList.toggle('hidden', count <= 0);
            }
            if (countLabel) {
                countLabel.innerText = count + ' item';
            }

            const entries = Object.entries(keranjangObj || {});
            if (entries.length === 0) {
                itemsContainer.innerHTML = `<div class="py-8 text-center text-slate-400 text-xs">Keranjang masih kosong.<br>Klik <b>+ Tambah</b> pada produk di bawah.</div>`;
                if (footer) footer.classList.add('hidden');
                return;
            }

            let html = '';
            let total = 0;

            entries.forEach(([id, item]) => {
                const subtotal = Number(item.harga) * Number(item.qty);
                total += subtotal;
                html += `
                    <div class="py-3 flex justify-between items-center gap-3 text-sm">
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-slate-800 leading-snug truncate">${item.nama}</p>
                            <p class="text-xs text-purple-600 font-semibold mt-0.5">
                                Rp ${subtotal.toLocaleString('id-ID')}
                                <span class="text-slate-400 font-normal">(@ Rp ${Number(item.harga).toLocaleString('id-ID')})</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" 
                                    onclick="ubahQtyKeranjang('${id}', 'kurang', event)" 
                                    title="Kurangi jumlah"
                                    class="w-7 h-7 flex items-center justify-center bg-slate-100 hover:bg-red-100 text-slate-700 hover:text-red-600 rounded-lg font-extrabold text-sm transition">
                                −
                            </button>
                            <span class="w-6 text-center text-xs font-extrabold text-slate-800">${item.qty}</span>
                            <button type="button" 
                                    onclick="ubahQtyKeranjang('${id}', 'tambah', event)" 
                                    title="Tambah jumlah"
                                    class="w-7 h-7 flex items-center justify-center bg-purple-100 hover:bg-purple-600 text-purple-700 hover:text-white rounded-lg font-extrabold text-sm transition">
                                +
                            </button>
                        </div>
                    </div>
                `;
            });

            itemsContainer.innerHTML = html;
            if (totalEl) totalEl.innerText = 'Rp ' + total.toLocaleString('id-ID');
            if (footer) footer.classList.remove('hidden');
        }
    </script>
</body>
</html>