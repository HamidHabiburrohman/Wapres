<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Closing extends Model
{
    protected $table = 'closing';
    
    protected $fillable = [
        'id_perusahaan',
        'produk_dibeli',
        'tanggal_pembelian',
        'tanggal_pengiriman'
    ];
    
    protected $casts = [
        'tanggal_pembelian' => 'date',
        'tanggal_pengiriman' => 'date'
    ];
    
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }
}