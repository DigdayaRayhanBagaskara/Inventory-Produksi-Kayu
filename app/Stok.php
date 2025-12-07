<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    protected $table = 'stok';
    protected $fillable = [
        'uniqid','tanggal', 'bahan_baku', 'hasil3p','hasil5p','total','keterangan'
    ];

    
}
