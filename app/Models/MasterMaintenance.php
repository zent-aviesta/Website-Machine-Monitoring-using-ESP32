<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterMaintenance extends Model
{
    use HasFactory;

    protected $table = 'master_maintenance';
    protected $fillable = ['target_jam', 'judul_tindakan', 'detail_tindakan'];
}