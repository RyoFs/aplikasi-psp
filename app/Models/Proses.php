<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proses extends Model
{
    protected $table = 'proses';
    protected $primaryKey = 'nopkr';
    public $timestamps = false;
    protected $fillable = [
         'nopkr','daftar_id','status', 'keterangan',
    ];

    public function daftar()
    {
        return $this->hasOne(Daftar::class, 'nopkr', 'nopkr');
    }
}
