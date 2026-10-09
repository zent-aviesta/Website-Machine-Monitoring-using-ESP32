<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatMaintenance extends Model
{
    use HasFactory;

    protected $table = 'riwayat_maintenance';
    protected $fillable = ['kode_mesin', 'target_jam', 'judul_tindakan', 'detail_tindakan', 'status', 'waktu_selesai'];
}