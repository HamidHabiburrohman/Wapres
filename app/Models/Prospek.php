<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prospek extends Model
{
    protected $table = 'prospek';
    
    protected $fillable = [
        'id_perusahaan',
        'keterangan',
        'tanggal_prospek'
    ];
    
    protected $casts = [
        'tanggal_prospek' => 'date'
    ];
    
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }
}