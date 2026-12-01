<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriGangguan extends Model
{
    use HasFactory;

    protected $table = 'histori_gangguans';

    protected $fillable = ['jenis_gangguan', 'waktu_muncul', 'waktu_selesai', 'durasi_detik'];
}