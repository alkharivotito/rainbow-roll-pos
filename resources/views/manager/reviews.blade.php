<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Pelanggan - Dashboard Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- NAVBAR MANAGER -->
    <header class="bg-purple-800 text-white px-6 py-4 shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <span class="text-2xl">⭐</span>
                <div>
                    <h1 class="font-extrabold text-lg leading-tight tracking-tight">Ulasan Pelanggan — Rainbow Roll</h1>
                    <p class="text-xs text-purple-200">Pantau kepuasan pelanggan & feedback produk</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('manager.dashboard') }}" class="px-4 py-2 text-xs sm:text-sm font-bold bg-white text-purple-800 hover:bg-purple-50 rounded-xl shadow-sm transition">
                    ← Kembali ke Dashboard
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold bg-red-500 hover:bg-red-600 px-3.5 py-2 rounded-xl shadow-sm transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="bg-emerald-600 text-white text-sm font-semibold px-6 py-3 text-center">
            ✅ {{ session('success') }}
        </div>
    @endif

    <main class="flex-1 max-w-7xl w-full mx-auto p-6 space-y-6">

        <!-- KARTU RINGKASAN RATING -->
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Rating Rata-Rata Toko</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <p class="text-3xl font-extrabold text-amber-500">{{ $rataRataRating }} <span class="text-base text-slate-400">/ 5.0</span></p>
                </div>
                <p class="text-xs text-slate-500 mt-1">Berdasarkan ulasan terverifikasi</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Ulasan Masuk</p>
                <p class="text-3xl font-extrabold text-purple-700 mt-1">{{ $totalReview }} <span class="text-sm font-semibold text-slate-400">ulasan</span></p>
                <p class="text-xs text-slate-500 mt-1">Dari seluruh pelanggan</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ulasan Bintang 5</p>
                <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $bintang5 }} <span class="text-sm font-semibold text-slate-400">pelanggan puas</span></p>
                <p class="text-xs text-slate-500 mt-1">Skor kepuasan tertinggi</p>
            </div>
        </section>

        <!-- FILTER BINTANG & DAFTAR ULASAN -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="font-extrabold text-base text-slate-900">Daftar Ulasan & Masukan Pelanggan</h2>
                    <p class="text-xs text-slate-500">Filter berdasarkan jumlah bintang untuk melihat kritik maupun pujian</p>
                </div>

                <!-- Tombol Filter Rating -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <a href="{{ route('manager.reviews') }}" 
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ !$filterRating ? 'bg-purple-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua
                    </a>
                    @for($b = 5; $b >= 1; $b--)
                        <a href="{{ route('manager.reviews', ['rating' => $b]) }}" 
                            class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ (int)$filterRating === $b ? 'bg-amber-400 text-slate-900' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $b }} ★
                        </a>
                    @endfor
                </div>
            </div>

            <!-- Grid Kartu Review -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($reviews as $rev)
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200/80 flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <p class="font-extrabold text-sm text-slate-900">{{ $rev->user->nama ?? 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $rev->created_at->format('d M Y, H:i') }} WIB</p>
                            </div>
                            <span class="text-xs font-extrabold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 shrink-0">
                                {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }}
                            </span>
                        </div>

                        <!-- Info Pesanan / Makanan yang Dibeli -->
                        @if($rev->transaksi && $rev->transaksi->details->count() > 0)
                            <div class="flex flex-wrap gap-1 pt-0.5">
                                @foreach($rev->transaksi->details as $det)
                                    <span class="inline-block text-[11px] font-semibold bg-purple-100/80 text-purple-800 px-2 py-0.5 rounded-md">
                                        🍰 {{ $det->barang->nama ?? 'Produk' }} ({{ $det->qty }}x)
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        @if($rev->komentar)
                            <p class="text-sm text-slate-700 leading-relaxed bg-white p-3.5 rounded-xl border border-slate-100">
                                "{{ $rev->komentar }}"
                            </p>
                        @else
                            <p class="text-xs italic text-slate-400 bg-white/70 p-3 rounded-xl border border-dashed border-slate-200">
                                Pelanggan hanya memberikan rating {{ $rev->rating }} bintang tanpa komentar.
                            </p>
                        @endif
                    </div>

                    <div class="flex justify-end pt-1">
                        <form action="{{ route('manager.reviews.destroy', $rev->id) }}" method="POST"
                                data-nama="{{ $rev->user->nama ?? 'pelanggan' }}"
                                onsubmit="return confirm('Hapus ulasan dari ' + this.dataset.nama + ' ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-red-500 hover:text-red-700 px-2.5 py-1 rounded-lg hover:bg-red-50 transition">
                                🗑️ Hapus Ulasan
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-12 text-center text-slate-400 text-sm">
                    Belum ada ulasan pelanggan{{ $filterRating ? " dengan rating {$filterRating} bintang" : '' }}.
                </div>
                @endforelse
            </div>
        </section>
    </main>

</body>
</html>