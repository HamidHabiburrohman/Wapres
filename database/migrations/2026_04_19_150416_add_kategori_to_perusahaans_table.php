<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perusahaans', function (Blueprint $table) {
            // Tambah kolom kategori
            $table->enum('kategori', ['Admin', 'Pertambangan', 'Plastik'])->default('Admin')->after('alamat');
            
            // Tambah kolom is_closing jika belum ada
            if (!Schema::hasColumn('perusahaans', 'is_closing')) {
                $table->boolean('is_closing')->default(false)->after('status_promosi');
            }
            
            // Tambah kolom tanggal_pembelian jika belum ada
            if (!Schema::hasColumn('perusahaans', 'tanggal_pembelian')) {
                $table->date('tanggal_pembelian')->nullable()->after('is_closing');
            }
        });
    }

    public function down(): void
    {
        Schema::table('perusahaans', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'is_closing', 'tanggal_pembelian']);
        });
    }
};