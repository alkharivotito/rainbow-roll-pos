<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->foreignId('id_pelanggan')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_kasir')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('metode_pembayaran', ['tunai', 'qris']);
            $table->enum('status_pembayaran', ['belum_dibayar', 'sudah_dibayar'])->default('belum_dibayar');
            $table->enum('status_pesanan', ['menunggu', 'diproses', 'siap_diambil', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->date('tanggal_ambil');
            $table->text('catatan')->nullable();
            $table->decimal('qty_harga', 12, 2);
            $table->decimal('nominal', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
