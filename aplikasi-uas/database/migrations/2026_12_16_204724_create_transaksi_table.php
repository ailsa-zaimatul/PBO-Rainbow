<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('id', 50)->primary(); // Contoh: TRX-20261217-001
            $table->string('id_kasir', 50)->nullable(); // Nullable jika pesanan dibuat mandiri oleh pelanggan
            $table->string('id_pelanggan', 50)->nullable(); 
            $table->enum('metode_pembayaran', ['tunai', 'qris']);
            $table->enum('status_pesanan', ['pesanan_masuk', 'diproses', 'siap_diambil', 'selesai'])->default('pesanan_masuk');
            $table->dateTime('waktu_tanggal_transaksi');
            $table->dateTime('tanggal_ambil')->nullable();
            $table->decimal('qty_harga', 12, 2); // Total harga belanja keseluruhan
            $table->decimal('nominal', 12, 2);   // Uang yang dibayarkan
            $table->decimal('kembalian', 12, 2)->default(0); // nominal - qty_harga
            $table->timestamps();

            // Foreign Keys
            $table->foreign('id_kasir')->references('id')->on('pengguna')->onDelete('set null');
            $table->foreign('id_pelanggan')->references('id')->on('pengguna')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};