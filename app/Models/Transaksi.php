<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    protected $fillable = ['kode_transaksi', 'id_pelanggan', 'id_kasir', 'metode_pembayaran', 'status_pembayaran', 'status_pesanan', 'tanggal_ambil', 'catatan', 'qty_harga', 'nominal', 'kembalian'];

    public function pelanggan() { return $this->belongsTo(User::class, 'id_pelanggan'); }
    public function kasir() { return $this->belongsTo(User::class, 'id_kasir'); }
    public function details() { return $this->hasMany(DetailTransaksi::class, 'id_transaksi'); }
}
