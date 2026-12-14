<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::where('status_po', 'aktif');
        if ($request->filled('cari')) {
            $query->where('nama', 'like', '%' . $request->cari . '%');
        }
        $barangs = $query->get();
        return view('pelanggan.home', compact('barangs'));
    }

    public function tambahKeranjang(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        if ($barang->stok < 1) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Stok produk sedang habis.'], 422);
            }
            return back()->with('error', 'Stok produk sedang habis.');
        }

        $keranjang = session()->get('keranjang', []);
        if (isset($keranjang[$id])) {
            $keranjang[$id]['qty']++;
        } else {
            $keranjang[$id] = [
                'nama'  => $barang->nama,
                'harga' => $barang->harga_jual,
                'qty'   => 1,
            ];
        }
        session()->put('keranjang', $keranjang);

        if ($request->wantsJson()) {
            return response()->json([
                'message'   => $barang->nama . ' ditambahkan ke keranjang!',
                'keranjang' => $keranjang,
                'count'     => array_sum(array_column($keranjang, 'qty')),
            ]);
        }

        return back()->with('success', $barang->nama . ' ditambahkan ke keranjang!');
    }

    public function keranjang()
    {
        $keranjang = session()->get('keranjang', []);
        return view('pelanggan.keranjang', compact('keranjang'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'tanggal_ambil'     => 'required|date|after:today',
            'metode_pembayaran' => 'required|in:tunai,qris',
            'catatan'           => 'nullable|string',
        ]);

        $keranjang = session()->get('keranjang', []);
        if (empty($keranjang)) return back()->with('error', 'Keranjang belanja kosong.');

        $transaksi = DB::transaction(function () use ($request, $keranjang) {
            $total = 0;
            foreach ($keranjang as $id => $item) {
                $barang = Barang::lockForUpdate()->findOrFail($id);
                if ($barang->stok < $item['qty']) {
                    throw new \Exception("Stok {$barang->nama} tidak mencukupi.");
                }
                $total += $barang->harga_jual * $item['qty'];
            }

            $trx = Transaksi::create([
                'kode_transaksi'    => 'TRX-' . date('ymd') . '-' . strtoupper(Str::random(4)),
                'id_pelanggan'      => Auth::id(),
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => 'belum_dibayar',
                'status_pesanan'    => 'menunggu',
                'tanggal_ambil'     => $request->tanggal_ambil,
                'catatan'           => $request->catatan,
                'qty_harga'         => $total,
                'nominal'           => 0,
            ]);

            foreach ($keranjang as $id => $item) {
                $barang = Barang::find($id);
                DetailTransaksi::create([
                    'id_transaksi'   => $trx->id,
                    'id_barang'      => $id,
                    'qty'            => $item['qty'],
                    'subtotal_harga' => $barang->harga_jual * $item['qty'],
                ]);
                $barang->decrement('stok', $item['qty']);
            }

            session()->forget('keranjang');
            return $trx;
        });

        if ($request->metode_pembayaran === 'qris') {
            return redirect()->route('pesanan.qris', $transaksi->id);
        }

        return redirect()->route('home')
            ->with('checkout_success', 'Pesanan Pre-Order Tunai berhasil dibuat! Kode Transaksi: ' . $transaksi->kode_transaksi)
            ->with('transaksi_id', $transaksi->id);
    }

    public function tampilQris($id)
    {
        $transaksi = Transaksi::where('id_pelanggan', Auth::id())->findOrFail($id);
        return view('pelanggan.qris', compact('transaksi'));
    }

    public function konfirmasiQris($id)
    {
        $transaksi = Transaksi::where('id_pelanggan', Auth::id())->findOrFail($id);
        $transaksi->update([
            'status_pembayaran' => 'sudah_dibayar',
            'nominal'           => $transaksi->qty_harga,
        ]);

        return redirect()->route('home')
            ->with('checkout_success', 'Pembayaran QRIS berhasil dikonfirmasi! Kode Transaksi: ' . $transaksi->kode_transaksi)
            ->with('transaksi_id', $transaksi->id);
    }

    public function pesananSaya()
    {
        $pesanans = Transaksi::where('id_pelanggan', Auth::id())->latest()->get();
        return view('pelanggan.pesanan', compact('pesanans'));
    }

    public function detailPesanan($id)
    {
        $transaksi = Transaksi::with('details.barang')->where('id_pelanggan', Auth::id())->findOrFail($id);
        return view('pelanggan.detail_pesanan', compact('transaksi'));
    }

    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['details.barang', 'pelanggan', 'kasir'])->findOrFail($id);
        $pdf = Pdf::loadView('struk.pdf', compact('transaksi'));
        return $pdf->download('Struk-' . $transaksi->kode_transaksi . '.pdf');
    }

    public function updateKeranjang(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:tambah,kurang',
        ]);

        $keranjang = session()->get('keranjang', []);
        if (!isset($keranjang[$id])) {
            return response()->json(['message' => 'Item tidak ditemukan di keranjang.'], 404);
        }

        $namaBarang = $keranjang[$id]['nama'];
        $pesan = '';

        if ($request->action === 'tambah') {
            $barang = Barang::findOrFail($id);
            if ($keranjang[$id]['qty'] + 1 > $barang->stok) {
                return response()->json(['message' => "Stok {$namaBarang} tidak mencukupi (Sisa: {$barang->stok})."], 422);
            }
            $keranjang[$id]['qty']++;
            $pesan = "Jumlah {$namaBarang} ditambah.";
        } else {
            if ($keranjang[$id]['qty'] > 1) {
                $keranjang[$id]['qty']--;
                $pesan = "Jumlah {$namaBarang} dikurangi.";
            } else {
                unset($keranjang[$id]);
                $pesan = "{$namaBarang} dihapus dari keranjang.";
            }
        }

        session()->put('keranjang', $keranjang);

        return response()->json([
            'message'   => $pesan,
            'keranjang' => $keranjang,
            'count'     => array_sum(array_column($keranjang, 'qty')),
        ]);
    }
}