<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->string('id', 50)->primary(); // Contoh: DTL-001
            $table->string('id_transaksi', 50);
            $table->unsignedBigInteger('id_barang'); // Menyesuaikan tipe data id pada tabel barang (Int)
            $table->integer('qty');
            $table->decimal('subtotal_harga', 12, 2); // qty * harga_jual saat transaksi
            $table->timestamps();

            // Foreign Keys
            $table->foreign('id_transaksi')->references('id')->on('transaksi')->onDelete('cascade');
            $table->foreign('id_barang')->references('id')->on('barang')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};