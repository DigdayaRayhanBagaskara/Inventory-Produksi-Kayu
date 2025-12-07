<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StokBulanan extends Model
{
    protected $table = 'stok_bulanan';
    protected $fillable = [
    'bulan_tahun','uniqid'
    ];
    public function stok(){
        return $this->hasMany(Stok::class, 'uniqid' ,'uniqid');
    }
}
