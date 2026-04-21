<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek apakah tabel closing sudah ada
        if (!Schema::hasTable('closing')) {
            Schema::create('closing', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_perusahaan')->constrained('perusahaans')->onDelete('cascade');
                $table->string('produk_dibeli')->nullable();
                $table->date('tanggal_pembelian');
                $table->decimal('nilai_kontrak', 15, 2)->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('closing');
    }
};