<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salinan extends Model
{
    protected $table = 'salinan';
    protected $primaryKey = 'nopkr';
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = [
        'nopkr','jenis', 'nama_pihak',
   ];
}
