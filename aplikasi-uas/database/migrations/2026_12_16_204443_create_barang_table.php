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
    Schema::create('barang', function (Blueprint $table) {
        $table->id(); // Integer Auto-Increment
        $table->string('nama', 150);
        $table->decimal('harga_beli', 12, 2); // Harga modal
        $table->decimal('harga_jual', 12, 2); // Harga jual ke pelanggan
        $table->string('alamat_gambar')->nullable(); // Menyimpan path/nama file gambar
        $table->text('deskripsi')->nullable();
        $table->enum('status_po', ['pre_order', 'non_pre_order'])->default('non_pre_order'); // Khusus status PO
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
