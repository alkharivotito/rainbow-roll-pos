<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ManagerController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->input('dari', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->input('sampai', now()->toDateString());

        // Statistik Utama
        $omzetHariIni = Transaksi::whereDate('updated_at', now()->toDateString())
            ->where('status_pembayaran', 'sudah_dibayar')
            ->sum('qty_harga');

        $omzetBulanIni = Transaksi::whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->where('status_pembayaran', 'sudah_dibayar')
            ->sum('qty_harga');

        $totalTransaksiLunas = Transaksi::where('status_pembayaran', 'sudah_dibayar')->count();
        $poMenunggu = Transaksi::where('status_pesanan', '!=', 'selesai')->count();

        // Laporan Transaksi Berdasarkan Filter Tanggal
        $laporans = Transaksi::with(['pelanggan', 'kasir', 'details.barang'])
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->latest()
            ->get();

        $totalOmzetFilter = $laporans->where('status_pembayaran', 'sudah_dibayar')->sum('qty_harga');
        $totalTunaiFilter = $laporans->where('status_pembayaran', 'sudah_dibayar')->where('metode_pembayaran', 'tunai')->sum('qty_harga');
        $totalQrisFilter  = $laporans->where('status_pembayaran', 'sudah_dibayar')->where('metode_pembayaran', 'qris')->sum('qty_harga');

        // Produk Terlaris
        $produkTerlaris = DetailTransaksi::select('id_barang', DB::raw('SUM(qty) as total_terjual'), DB::raw('SUM(subtotal_harga) as total_pendapatan'))
            ->with('barang')
            ->whereHas('transaksi', function ($q) {
                $q->where('status_pembayaran', 'sudah_dibayar');
            })
            ->groupBy('id_barang')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // Daftar Semua Produk & Monitoring Pre-Order
        $barangs = Barang::orderBy('nama', 'asc')->get();
        $semuaPreOrder = Transaksi::with(['pelanggan', 'details.barang'])
            ->where('kode_transaksi', 'like', 'TRX-%')
            ->orderBy('tanggal_ambil', 'asc')
            ->get();

        return view('manager.dashboard', compact(
            'tanggalMulai',
            'tanggalAkhir',
            'omzetHariIni',
            'omzetBulanIni',
            'totalTransaksiLunas',
            'poMenunggu',
            'laporans',
            'totalOmzetFilter',
            'totalTunaiFilter',
            'totalQrisFilter',
            'produkTerlaris',
            'barangs',
            'semuaPreOrder'
        ));
    }

    public function storeBarang(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'harga_jual'    => 'required|numeric|min:0',
            'stok'          => 'required|integer|min:0',
            'status_po'     => 'required|in:aktif,nonaktif',
            'deskripsi'     => 'nullable|string',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $pathGambar = null;
        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')->store('produk', 'public');
        }

        Barang::create([
            'nama'          => $request->nama,
            'harga_jual'    => $request->harga_jual,
            'stok'          => $request->stok,
            'status_po'     => $request->status_po,
            'deskripsi'     => $request->deskripsi,
            'alamat_gambar' => $pathGambar,
        ]);

        return back()->with('success', 'Produk baru "' . $request->nama . '" berhasil ditambahkan!');
    }

    public function updateBarang(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama'          => 'required|string|max:255',
            'harga_jual'    => 'required|numeric|min:0',
            'stok'          => 'required|integer|min:0',
            'status_po'     => 'required|in:aktif,nonaktif',
            'deskripsi'     => 'nullable|string',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $pathGambar = $barang->alamat_gambar;
        if ($request->hasFile('gambar')) {
            if ($pathGambar && Storage::disk('public')->exists($pathGambar)) {
                Storage::disk('public')->delete($pathGambar);
            }
            $pathGambar = $request->file('gambar')->store('produk', 'public');
        }

        $barang->update([
            'nama'          => $request->nama,
            'harga_jual'    => $request->harga_jual,
            'stok'          => $request->stok,
            'status_po'     => $request->status_po,
            'deskripsi'     => $request->deskripsi,
            'alamat_gambar' => $pathGambar,
        ]);

        return back()->with('success', 'Data produk "' . $barang->nama . '" berhasil diperbarui!');
    }

    public function destroyBarang($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->alamat_gambar && Storage::disk('public')->exists($barang->alamat_gambar)) {
            Storage::disk('public')->delete($barang->alamat_gambar);
        }

        $nama = $barang->nama;
        $barang->delete();

        return back()->with('success', 'Produk "' . $nama . '" telah dihapus.');
    }
}