<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KasirController extends Controller
{
    public function index()
    {
        $barangs = Barang::orderBy('nama', 'asc')->get();

        $pesananOnline = Transaksi::with(['pelanggan', 'details.barang'])
            ->where('status_pesanan', '!=', 'selesai')
            ->orderBy('tanggal_ambil', 'asc')
            ->get();

        $riwayatHariIni = Transaksi::with(['pelanggan', 'kasir', 'details.barang'])
            ->whereDate('updated_at', now()->toDateString())
            ->where(function ($q) {
                $q->where('status_pesanan', 'selesai')
                  ->orWhere('status_pembayaran', 'sudah_dibayar');
            })
            ->latest('updated_at')
            ->get();

        $pendapatanHariIni = $riwayatHariIni
            ->where('status_pembayaran', 'sudah_dibayar')
            ->sum('qty_harga');

        $pendapatanTunai = $riwayatHariIni
            ->where('status_pembayaran', 'sudah_dibayar')
            ->where('metode_pembayaran', 'tunai')
            ->sum('qty_harga');

        $pendapatanQris = $riwayatHariIni
            ->where('status_pembayaran', 'sudah_dibayar')
            ->where('metode_pembayaran', 'qris')
            ->sum('qty_harga');

        return view('kasir.index', compact(
            'barangs',
            'pesananOnline',
            'riwayatHariIni',
            'pendapatanHariIni',
            'pendapatanTunai',
            'pendapatanQris'
        ));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items'             => 'required|string',
            'metode_pembayaran' => 'required|in:tunai,qris',
            'uang_bayar'        => 'nullable|numeric|min:0',
        ]);

        $items = json_decode($request->items, true);

        if (!is_array($items) || count($items) === 0) {
            return back()->with('error', 'Keranjang kasir masih kosong.');
        }

        /** @var \App\Models\Transaksi $transaksi */
        $transaksi = null;

        try {
            DB::transaction(function () use ($items, $request, &$transaksi) {
                $total = 0;

                foreach ($items as $item) {
                    $barang = Barang::lockForUpdate()->findOrFail($item['id']);
                    if ($barang->stok < $item['qty']) {
                        throw new \Exception("Stok {$barang->nama} tidak mencukupi (Sisa: {$barang->stok}).");
                    }
                    $total += $barang->harga_jual * $item['qty'];
                }

                $nominalBayar = $total;
                if ($request->metode_pembayaran === 'tunai') {
                    $nominalBayar = (float) ($request->uang_bayar ?? 0);
                    if ($nominalBayar < $total) {
                        throw new \Exception('Nominal uang tunai kurang dari total tagihan.');
                    }
                }

                $transaksi = Transaksi::create([
                    'kode_transaksi'    => 'POS-' . date('ymd') . '-' . strtoupper(Str::random(4)),
                    'id_pelanggan'      => Auth::id(),
                    'id_kasir'          => Auth::id(),
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'status_pembayaran' => 'sudah_dibayar',
                    'status_pesanan'    => 'selesai',
                    'tanggal_ambil'     => now()->toDateString(),
                    'catatan'           => 'Transaksi Kasir Langsung',
                    'qty_harga'         => $total,
                    'nominal'           => $nominalBayar,
                ]);

                foreach ($items as $item) {
                    $barang = Barang::findOrFail($item['id']);
                    $barang->decrement('stok', $item['qty']);

                    DetailTransaksi::create([
                        'id_transaksi'   => $transaksi->id,
                        'id_barang'      => $barang->id,
                        'qty'            => $item['qty'],
                        'subtotal_harga' => $barang->harga_jual * $item['qty'],
                    ]);
                }
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()
            ->with('success', 'Transaksi berhasil! Kode: ' . $transaksi->kode_transaksi)
            ->with('transaksi_id', $transaksi->id);
    }

    public function bayarTunai($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'id_kasir'          => Auth::id(),
            'status_pembayaran' => 'sudah_dibayar',
            'nominal'           => $transaksi->qty_harga,
        ]);

        return back()->with('success', 'Pembayaran tunai untuk ' . $transaksi->kode_transaksi . ' dikonfirmasi.');
    }

    public function updateStatus(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'id_kasir'       => Auth::id(),
            'status_pesanan' => $request->status ?? 'selesai',
        ]);

        return back()->with('success', 'Status pesanan ' . $transaksi->kode_transaksi . ' diperbarui menjadi ' . strtoupper($transaksi->status_pesanan) . '.');
    }
}