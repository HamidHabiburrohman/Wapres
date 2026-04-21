<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('closing', function (Blueprint $table) {
            if (Schema::hasColumn('closing', 'nilai_kontrak')) {
                $table->dropColumn('nilai_kontrak');
            }
            if (Schema::hasColumn('closing', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('closing', function (Blueprint $table) {
            $table->decimal('nilai_kontrak', 15, 2)->nullable();
            $table->text('keterangan')->nullable();
        });
    }
};