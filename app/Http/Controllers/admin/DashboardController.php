<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\StokBulanan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {

        $data = [];
        $bahan_baku = 0;
        $stokbulanan = StokBulanan::orderBy('bulan_tahun', 'ASC')->get();
        $cek = StokBulanan::count();
        if($cek > 0){
            foreach($stokbulanan as $row){
                $data += [$row->uniqid => [

                    "bahan_baku" => 0,
                    "hasil3p" => 0,
                    "hasil5p" => 0,
                ]];
                foreach($row->stok as $stok){
                    if($stok->uniqid == $row->uniqid){
                        $data[$row->uniqid]["bahan_baku"] += $stok->bahan_baku;
                        $data[$row->uniqid]["hasil3p"] += $stok->hasil3p;
                        $data[$row->uniqid]["hasil5p"] += $stok->hasil5p;
                    }
                }
            }
        }
        return view('admin.dashboard', compact('stokbulanan','data'));
    }
}
