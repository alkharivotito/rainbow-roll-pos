<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Manager Toko',
            'username' => 'manager',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
        ]);

        User::create([
            'nama' => 'Kasir Toko',
            'username' => 'kasir',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
        ]);

        User::create([
            'nama' => 'Pelanggan Demo1',
            'nomer_telepon' => '081234567890',
            'password' => Hash::make('pelanggan123'),
            'role' => 'pelanggan',
        ]);

        $produks = [
            ['nama' => 'Rainbow Snack Roll Original', 'harga_beli' => 7000, 'harga_jual' => 15000, 'stok' => 50, 'deskripsi' => 'Gulungan snack renyah berlapis warna pelangi dengan rasa vanila lembut.'],
            ['nama' => 'Rainbow Snack Roll Cokelat', 'harga_beli' => 10500, 'harga_jual' => 17000, 'stok' => 50, 'deskripsi' => 'Rainbow roll dengan isian cokelat leleh yang manis dan gurih.'],
            ['nama' => 'Rainbow Snack Roll Keju', 'harga_beli' => 11000, 'harga_jual' => 18000, 'stok' => 50, 'deskripsi' => 'Perpaduan keju gurih dan tekstur renyah dalam gulungan warna-warni.'],
            ['nama' => 'Rainbow Snack Roll Strawberry', 'harga_beli' => 10500, 'harga_jual' => 17000, 'stok' => 50, 'deskripsi' => 'Isian selai stroberi segar dengan aroma manis yang khas.'],
        ];

        foreach ($produks as $p) {
            Barang::create($p);
        }
    }
}