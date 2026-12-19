<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'anggota_id',
        'judul_laporan',
        'isi_laporan',
        'status',
    ];
}
