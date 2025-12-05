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
        // Ubah nama tabel produks menjadi barangs
        Schema::rename('produk', 'barangs');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Balik lagi dari barangs ke produks
        Schema::rename('barangs', 'produk');
    }
};