<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perusahaans', function (Blueprint $table) {
            // Hapus kolom yang tidak diperlukan
            if (Schema::hasColumn('perusahaans', 'status_promosi')) {
                $table->dropColumn('status_promosi');
            }
            if (Schema::hasColumn('perusahaans', 'is_closing')) {
                $table->dropColumn('is_closing');
            }
            if (Schema::hasColumn('perusahaans', 'tanggal_pembelian')) {
                $table->dropColumn('tanggal_pembelian');
            }
        });
    }

    public function down(): void
    {
        Schema::table('perusahaans', function (Blueprint $table) {
            $table->enum('status_promosi', ['Prospek', 'Non Prospek'])->default('Prospek');
            $table->boolean('is_closing')->default(false);
            $table->date('tanggal_pembelian')->nullable();
        });
    }
};