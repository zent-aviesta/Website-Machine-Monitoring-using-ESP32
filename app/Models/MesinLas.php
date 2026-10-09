<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MesinLas extends Model
{
    use HasFactory;

    protected $table = 'mesin_las';
    protected $fillable = ['kode_mesin', 'nama_mesin', 'status', 'last_on'];
}