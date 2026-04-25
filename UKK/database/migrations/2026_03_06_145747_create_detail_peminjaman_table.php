<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
Schema::create('detail_peminjaman', function (Blueprint $table) {
    $table->id();
    $table->foreignId('peminjaman_id')->constrained('peminjaman')->cascadeOnDelete();
    $table->foreignId('alat_id')->constrained('alats')->cascadeOnDelete();
    $table->string('kode_unit')->nullable(); 
    $table->integer('jumlah');
    $table->decimal('harga', 12, 2);
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
    }
};