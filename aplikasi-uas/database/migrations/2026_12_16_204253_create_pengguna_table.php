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
        Schema::create('pengguna', function (Blueprint $table) {
            $table->string('id', 50)->primary(); // Contoh: USR-001
            $table->string('nama', 100);
            $table->string('nomer_telepon', 20)->unique();
            $table->text('password');
            $table->enum('role', ['pelanggan', 'kasir', 'manajer'])->default('pelanggan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
