<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perubahan extends Model
{
    protected $table = 'perubahan';
    protected $primaryKey = 'nopkr';
    public $timestamps = false;
    protected $fillable = [
         'nopkr', 'status', 'keterangan',
    ];
}
