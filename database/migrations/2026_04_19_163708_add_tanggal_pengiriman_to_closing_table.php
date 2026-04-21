<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('closing', function (Blueprint $table) {
            // Tambah kolom tanggal_pengiriman
            if (!Schema::hasColumn('closing', 'tanggal_pengiriman')) {
                $table->date('tanggal_pengiriman')->nullable()->after('tanggal_pembelian');
            }
        });
    }

    public function down(): void
    {
        Schema::table('closing', function (Blueprint $table) {
            if (Schema::hasColumn('closing', 'tanggal_pengiriman')) {
                $table->dropColumn('tanggal_pengiriman');
            }
        });
    }
};