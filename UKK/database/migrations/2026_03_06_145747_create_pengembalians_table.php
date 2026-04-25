<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjaman')->cascadeOnDelete();
            $table->date('tanggal_dikembalikan');
            $table->string('kondisi')->nullable(); 
            $table->integer('denda')->default(0);
            $table->enum('status', ['menunggu_konfirmasi', 'dikembalikan', 'terlambat', 'ditolak'])->default('menunggu_konfirmasi');
                $table->enum('status_bayar', ['belum', 'sudah'])->default('belum');
                $table->enum('metode_pengembalian', ['uang', 'barang'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};