<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NonProspek extends Model
{
    protected $table = 'non_prospek';
    
    protected $fillable = [
        'id_perusahaan',
        'alasan',
        'tanggal_non_prospek'
    ];
    
    protected $casts = [
        'tanggal_non_prospek' => 'date'
    ];
    
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }
}