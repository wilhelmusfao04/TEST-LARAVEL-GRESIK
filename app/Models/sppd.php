<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sppd extends Model
{
    use HasFactory;

    protected $table = 'sppd';
    protected $primaryKey = 'id';

    protected $fillable = [
        'pegawai_id',
        'kegiatan_id',
        'kota_id',
        'tgl_berangkat',
        'tgl_pulang',
        'total_biaya',
        'lampiran',
        'status'
    ];
}
