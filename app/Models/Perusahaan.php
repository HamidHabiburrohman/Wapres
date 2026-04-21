<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    protected $table = 'perusahaans';
    
    protected $fillable = [
        'nama_perusahaan',
        'no_tlp',
        'alamat',
        'kategori',
        'gmaps_url'
    ];
    
    // Relasi ke tabel prospek
    public function prospek()
    {
        return $this->hasOne(Prospek::class, 'id_perusahaan');
    }
    
    // Relasi ke tabel non_prospek
    public function nonProspek()
    {
        return $this->hasOne(NonProspek::class, 'id_perusahaan');
    }
    
    // Relasi ke tabel closing
    public function closing()
    {
        return $this->hasOne(Closing::class, 'id_perusahaan');
    }
    
    // Relasi ke tabel laporan
    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'id_perusahaan');
    }
    
    // Helper untuk mendapatkan status
    public function getStatusAttribute()
    {
        if ($this->closing) {
            return 'Closing';
        } elseif ($this->prospek) {
            return 'Prospek';
        } elseif ($this->nonProspek) {
            return 'Non Prospek';
        }
        return 'Belum Ditentukan';
    }
    
    // Badge status untuk tampilan
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Prospek' => 'success',
            'Non Prospek' => 'danger',
            'Closing' => 'warning',
            default => 'secondary'
        };
    }
    
    // Badge kategori
    public function getKategoriBadgeAttribute()
    {
        return match($this->kategori) {
            'Admin' => 'primary',
            'Pertambangan' => 'warning',
            'Plastik' => 'info',
            default => 'secondary'
        };
    }
}