<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Daftar extends Model
{
    protected $table = 'daftar';
    protected $keyType = 'string'; 
    public $timestamps = false;
    protected $fillable = [
      'id','nopkr','nama','tempat_lahir','tanggal_lahir','email', 'nohp', 'alamat','pekerjaan','agama','pendidikan',
    ];

    public function proses()
    {
        return $this->belongsTo(Proses::class, 'nopkr', 'nopkr');
    }
}
