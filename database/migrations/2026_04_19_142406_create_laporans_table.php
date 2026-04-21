<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_perusahaan')->constrained('perusahaans')->onDelete('cascade');
            $table->text('laporan_detail');
            $table->date('tanggal_laporan');
            $table->enum('jenis_kegiatan', ['Telepon', 'Email', 'Kunjungan', 'Follow Up']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};