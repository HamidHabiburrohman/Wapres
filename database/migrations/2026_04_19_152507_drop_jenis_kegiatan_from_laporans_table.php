<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            if (Schema::hasColumn('laporans', 'jenis_kegiatan')) {
                $table->dropColumn('jenis_kegiatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->enum('jenis_kegiatan', ['Telepon', 'Email', 'Kunjungan', 'Follow Up'])->nullable();
        });
    }
};