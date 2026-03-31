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
        Schema::table('peminjamans', function (Blueprint $table) {
            // Ubah kolom status menjadi enum dengan lebih banyak pilihan
            $table->string('status')->default('menunggu_konfirmasi')->change();
            // Status: menunggu_konfirmasi, dipinjam, menunggu_pengembalian, dikembalikan, ditolak
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            //
        });
    }
};
