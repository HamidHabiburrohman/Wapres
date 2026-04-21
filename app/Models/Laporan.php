<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporans';
    
    protected $fillable = [
        'id_perusahaan',
        'laporan_detail',
        'tanggal_laporan'
    ];
    
    protected $casts = [
        'tanggal_laporan' => 'date'
    ];
    
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }
}