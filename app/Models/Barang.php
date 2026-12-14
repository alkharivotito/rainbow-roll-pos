<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $fillable = ['nama', 'harga_beli', 'harga_jual', 'stok', 'alamat_gambar', 'deskripsi', 'status_po'];
}
