<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_alats', function (Blueprint $table) {
            $table->boolean('is_dipinjam')->default(false)->after('kondisi');
        });
    }

    public function down(): void
    {
        Schema::table('detail_alats', function (Blueprint $table) {
            $table->dropColumn('is_dipinjam');
        });
    }
};