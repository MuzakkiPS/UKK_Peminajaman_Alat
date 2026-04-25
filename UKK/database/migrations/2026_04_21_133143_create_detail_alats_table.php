<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_alats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alat_id')->constrained('alats')->cascadeOnDelete();
            $table->string('kode_unit')->unique();  
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_sedang', 'rusak_berat', 'hilang'])->default('baik');
            $table->text('keterangan')->nullable();  
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_alats');
    }
};