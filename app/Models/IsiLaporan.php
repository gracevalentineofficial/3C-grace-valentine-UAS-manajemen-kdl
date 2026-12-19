<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsiLaporan extends Model
{
    protected $table = 'isi_laporan';

    protected $fillable = [
        'laporan_id',
        'anggota_id',
        'isi_laporan',
        'status',
    ];

    public function laporan(){
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    public function pemilik(){
        return $this->belongsTo(Laporan::class, 'anggota_id');
    }
}
