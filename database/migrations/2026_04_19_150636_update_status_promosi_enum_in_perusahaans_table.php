<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah kolom status_promosi
        DB::statement("ALTER TABLE perusahaans MODIFY COLUMN status_promosi ENUM('Prospek', 'Non Prospek') DEFAULT 'Prospek'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE perusahaans MODIFY COLUMN status_promosi ENUM('Belum Dihubungi', 'Tertarik', 'Tidak Tertarik', 'Closing') DEFAULT 'Belum Dihubungi'");
    }
};