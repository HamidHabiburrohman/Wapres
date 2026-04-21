<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan', 200);
            $table->string('no_tlp', 20);
            $table->text('alamat');
            $table->string('gmaps_url')->nullable();
            $table->enum('status_promosi', ['Belum Dihubungi', 'Tertarik', 'Tidak Tertarik', 'Closing'])->default('Belum Dihubungi');
            $table->date('tanggal_closing')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perusahaans');
    }
};