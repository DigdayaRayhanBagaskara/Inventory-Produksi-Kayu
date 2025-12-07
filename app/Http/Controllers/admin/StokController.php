<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Stok;
use App\StokBulanan;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Whoops\Run;

class StokController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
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
        return view('admin.stok.index', compact('stokbulanan','data'));
    }

    public function analisisrls()
    {
        
        $data = [];
        $bahan_baku = 0;
        $stokbulanan = StokBulanan::orderBy('bulan_tahun', 'ASC')->get();
        $cek = StokBulanan::count();
        $i = 1;
        if($cek > 0){
            foreach($stokbulanan as $row){
                $a = 0;
                $b = 0;
                $data += [$row->uniqid => [
                    "x" => 0,
                    "y" => 0,
                    "x2" => 0,
                    "xy" => 0,
                    "Y" => 0,
                ],
                "jmlhx" => 0,
                "jmlhy" => 0,
                "jmlhx2" => 0,
                "jmlhxy" => 0,
                "jmlhse" => 0,
                "RMSE" => 0,
                "pbulan" => 0,
                "p" => 0,
                ];
                $data["jmlhx"] += $i;
                $data["jmlhx2"] += pow($i, 2);
                $data[$row->uniqid]["x2"] += pow($i, 2);
                foreach($row->stok as $stok){
                    $data["jmlhy"] += $stok->bahan_baku;
                    if($stok->uniqid == $row->uniqid){
                        $data[$row->uniqid]["x"] = $i;
                        $data[$row->uniqid]["y"] += $stok->bahan_baku;
                        $data[$row->uniqid]["xy"] += $i * $stok->bahan_baku;
                    }
                }
                $data["jmlhxy"] += $data[$row->uniqid]["xy"];
                $i++;
            }
            $a = (($data["jmlhy"] * $data["jmlhx2"]) - ($data["jmlhx"] * $data["jmlhxy"])) / (($cek *($data["jmlhx2"])) - (pow($data["jmlhx"], 2)));
            $data[$row->uniqid]["Y"] = $a+($b*$i);
            $b = (($cek * $data["jmlhxy"]) - ($data["jmlhx"] * $data["jmlhy"])) / (($cek *($data["jmlhx2"])) - (pow($data["jmlhx"], 2)));
            $i = 1;
            foreach($stokbulanan as $row){
                $data[$row->uniqid]["Y"] = $a+($b*$i);
                $data[$row->uniqid]["error"] = $data[$row->uniqid]["y"] - $data[$row->uniqid]["Y"];
                $data[$row->uniqid]["squareerror"] = pow($data[$row->uniqid]["error"],2);
                $data["jmlhse"] += $data[$row->uniqid]["squareerror"];
                $data["RMSE"] = sqrt($data["jmlhse"]/$cek);
                $data["pbulan"] = $cek+1;
                $data["p"] = $a + ($b * $data["pbulan"]);
                $data["tt"] = $data["p"] + $data["RMSE"];
                $data["tr"] = $data["p"] - $data["RMSE"];
                $i++;
            }
        }
        return view('admin.analisisrls.index', compact('stokbulanan','data','cek'));
    }

    public function terapkanx(Request $request)
    {
        $data = [];
        $awal = $request->awal;
        $akhir = $request->akhir;
        $semua = StokBulanan::orderBy('bulan_tahun', 'ASC')->get();
        $bahan_baku = 0;
        if($awal == $akhir){
            $stokbulanan = StokBulanan::where('bulan_tahun', $awal)->orderBy('bulan_tahun', 'ASC')->get();
            $cek = StokBulanan::where('bulan_tahun', $awal)->count();
            $i = 1;
            if($cek > 0){
                foreach($stokbulanan as $row){
                    $a = 0;
                    $b = 0;
                    $data += [$row->uniqid => [
                        "y" => 0,
                        "x2" => 0,
                        "xy" => 0,
                        "Y" => 0,
                    ],
                    "jmlhx" => 0,
                    "jmlhy" => 0,
                    "jmlhx2" => 0,
                    "jmlhxy" => 0,
                    "jmlhse" => 0,
                    "RMSE" => 0,
                    ];
                    $data["jmlhx"] += $i;
                    $data["jmlhx2"] += pow($i, 2);
                    $data[$row->uniqid]["x2"] += pow($i, 2);
                    foreach($row->stok as $stok){
                        $data["jmlhy"] += $stok->bahan_baku;
                        if($stok->uniqid == $row->uniqid){
                            $data[$row->uniqid]["x"] = $i;
                            $data[$row->uniqid]["y"] += $stok->bahan_baku;
                            $data[$row->uniqid]["xy"] += $i * $stok->bahan_baku;
                        }
                    }
                    $data["jmlhxy"] += $data[$row->uniqid]["xy"];
                    $i++;
                }
                $i = 1;
                foreach($stokbulanan as $row){
                    $data[$row->uniqid]["Y"] = $a+($b*$i);
                    $data[$row->uniqid]["error"] = $data[$row->uniqid]["y"] - $data[$row->uniqid]["Y"];
                    $data[$row->uniqid]["squareerror"] = pow($data[$row->uniqid]["error"],2);
                    $data["jmlhse"] += $data[$row->uniqid]["squareerror"];
                    $data["RMSE"] = sqrt($data["jmlhse"]/$cek);
                    $data["pbulan"] = $cek+1;
                    $data["p"] = $a + ($b * $data["pbulan"]);
                    $data["tt"] = $data["p"] + $data["RMSE"];
                    $data["tr"] = $data["p"] - $data["RMSE"];
                    $i++;
                }
            }
        }else{
            $stokbulanan = StokBulanan::where('bulan_tahun', '>=', $awal)->where('bulan_tahun', '<=', $akhir)->orderBy('bulan_tahun', 'ASC')->get();
            $cek = StokBulanan::where('bulan_tahun', '>=', $awal)->where('bulan_tahun', '<=', $akhir)->count();
            $i = 1;
            if($cek > 0){
                foreach($stokbulanan as $row){
                    $a = 0;
                    $b = 0;
                    $data += [$row->uniqid => [
                        "y" => 0,
                        "x2" => 0,
                        "xy" => 0,
                        "Y" => 0,
                    ],
                    "jmlhx" => 0,
                    "jmlhy" => 0,
                    "jmlhx2" => 0,
                    "jmlhxy" => 0,
                    "jmlhse" => 0,
                    "RMSE" => 0,
                    ];
                    $data["jmlhx"] += $i;
                    $data["jmlhx2"] += pow($i, 2);
                    $data[$row->uniqid]["x2"] += pow($i, 2);
                    foreach($row->stok as $stok){
                        $data["jmlhy"] += $stok->bahan_baku;
                        if($stok->uniqid == $row->uniqid){
                            $data[$row->uniqid]["x"] = $i;
                            $data[$row->uniqid]["y"] += $stok->bahan_baku;
                            $data[$row->uniqid]["xy"] += $i * $stok->bahan_baku;
                        }
                    }
                    $data["jmlhxy"] += $data[$row->uniqid]["xy"];
                    $i++;
                }
                $a = (($data["jmlhy"] * $data["jmlhx2"]) - ($data["jmlhx"] * $data["jmlhxy"])) / (($cek *($data["jmlhx2"])) - (pow($data["jmlhx"], 2)));
                $data[$row->uniqid]["Y"] = $a+($b*$i);
                $b = (($cek * $data["jmlhxy"]) - ($data["jmlhx"] * $data["jmlhy"])) / (($cek *($data["jmlhx2"])) - (pow($data["jmlhx"], 2)));
                $i = 1;
                foreach($stokbulanan as $row){
                    $data[$row->uniqid]["Y"] = $a+($b*$i);
                    $data[$row->uniqid]["error"] = $data[$row->uniqid]["y"] - $data[$row->uniqid]["Y"];
                    $data[$row->uniqid]["squareerror"] = pow($data[$row->uniqid]["error"],2);
                    $data["jmlhse"] += $data[$row->uniqid]["squareerror"];
                    $data["RMSE"] = sqrt($data["jmlhse"]/$cek);
                    $data["pbulan"] = $cek+1;
                    $data["p"] = $a + ($b * $data["pbulan"]);
                    $data["tt"] = $data["p"] + $data["RMSE"];
                    $data["tr"] = $data["p"] - $data["RMSE"];
                    $i++;
                }
            }
        }
        return view('admin.analisisrls.indexs', compact('stokbulanan','data','semua','awal','akhir','cek'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.stok.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date', 'max:255'],
            'bahan_baku' => ['required', 'string', 'max:255'],
            'hasil3p' => ['required', 'string', 'max:255'],
            'hasil5p' => ['required', 'string', 'max:255'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);
        $data = $request->all();
        $date = \Carbon\Carbon::create($data['tanggal'])->format('Y-m');
        $uniqid = uniqid();
        $cekstokbulanan = StokBulanan::where('bulan_tahun',$date)->count();
        if($cekstokbulanan > 0){
            $stokbulanan = StokBulanan::where('bulan_tahun',$date)->first();
            $data['total'] =  $data['hasil3p'] + $data['hasil5p'];
            $data['uniqid'] = $stokbulanan->uniqid;
            Stok::create($data);
            return redirect('/admin/stok')->with('status', 'Selamat data berhasil ditambahkan!');
        }else{
            $bulanan['bulan_tahun'] = \Carbon\Carbon::create($data['tanggal'])->format('Y-m');
            $bulanan['uniqid'] = $uniqid;
            StokBulanan::create($bulanan);

            $data['total'] =  $data['hasil3p'] + $data['hasil5p'];
            $data['uniqid'] = $uniqid;
            Stok::create($data);
            return redirect('/admin/stok')->with('status', 'Selamat data berhasil ditambahkan!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Stok  $stok
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $stokbulanan = StokBulanan::where('id',$id)->first();
        $stok = Stok::where('uniqid', $stokbulanan->uniqid)->get();
        $bahan_baku = Stok::where('uniqid', $stokbulanan->uniqid)->sum('bahan_baku');
        $hasil3p = Stok::where('uniqid', $stokbulanan->uniqid)->sum('hasil3p');
        $hasil5p = Stok::where('uniqid', $stokbulanan->uniqid)->sum('hasil5p');
        $total = $hasil3p + $hasil5p;
        return view('admin.stok.show', compact('stok','id','stokbulanan','total','bahan_baku','hasil3p','hasil5p'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Stok  $stok
     * @return \Illuminate\Http\Response
     */
    public function edit(Stok $stok)
    {
        $id = StokBulanan::where('uniqid', $stok->uniqid)->first()->id;
        return view('admin.stok.edit', compact('stok','id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Stok  $stok
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Stok $stok)
    {
        $request->validate([
            'tanggal' => ['required', 'date', 'max:255'],
            'bahan_baku' => ['required', 'string', 'max:255'],
            'hasil3p' => ['required', 'string', 'max:255'],
            'hasil5p' => ['required', 'string', 'max:255'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);
        $data = $request->all();
        $date = \Carbon\Carbon::create($data['tanggal'])->format('Y-m');
        $uniqid = uniqid();
        $id = StokBulanan::where('uniqid', $stok->uniqid)->first()->id;
        $cekstokbulanan = StokBulanan::where('bulan_tahun',$date)->count();
        if($cekstokbulanan > 0){
            $stokbulanan = StokBulanan::where('bulan_tahun',$date)->first();
            $data['total'] =  $data['hasil3p'] + $data['hasil5p'];
            $data['uniqid'] = $stokbulanan->uniqid;
            Stok::find($stok->id)->update($data);
            return redirect('/admin/stok/'.$id)->with('status', 'Selamat data berhasil diubah!');
        }else{
            $bulanan['bulan_tahun'] = \Carbon\Carbon::create($data['tanggal'])->format('Y-m');
            $bulanan['uniqid'] = $uniqid;
            StokBulanan::create($bulanan);

            $data['total'] =  $data['hasil3p'] + $data['hasil5p'];
            $data['uniqid'] = $uniqid;
            Stok::find($stok->id)->update($data);
            return redirect('/admin/stok/'.$id)->with('status', 'Selamat data berhasil diubah!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Stok  $stok
     * @return \Illuminate\Http\Response
     */
    public function destroy(Stok $stok)
    {
        Stok::destroy($stok->id);
        $cek = Stok::where('uniqid', $stok->uniqid)->count();
        if($cek == 0){
            $id = StokBulanan::where('uniqid', $stok->uniqid)->first()->id;
            StokBulanan::destroy($id);
            return redirect('/admin/stok')->with('status', 'Data berhasil dihapus!');
        }else{
            $id = StokBulanan::where('uniqid', $stok->uniqid)->first()->id;
            return redirect('/admin/stok/'.$id)->with('status', 'Data berhasil dihapus!');
        }

    }
    public function cetakstokbulanan(){
        $data = [];
        $bahan_baku = 0;
        $date = date('Y-m-d h:i:s');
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
        $pdf = PDF::loadView('admin.stok.cetak', compact('date','stokbulanan','data'))->setPaper('A3', 'Potrait');
        return $pdf->stream('LaporanDataStokBulanan.pdf');
    }
    public function cetakstokharian(Request $request){
        $date = date('Y-m-d h:i:s');
        $stokbulanan = StokBulanan::where('id',$request->id)->first();
        $stok = Stok::where('uniqid', $stokbulanan->uniqid)->get();
        $bahan_baku = Stok::where('uniqid', $stokbulanan->uniqid)->sum('bahan_baku');
        $hasil3p = Stok::where('uniqid', $stokbulanan->uniqid)->sum('hasil3p');
        $hasil5p = Stok::where('uniqid', $stokbulanan->uniqid)->sum('hasil5p');
        $total = $hasil3p + $hasil5p;
        $pdf = PDF::loadView('admin.stok.cetaks', compact('date','stok','stokbulanan','total','bahan_baku','hasil3p','hasil5p'))->setPaper('A3', 'Potrait');
        return $pdf->stream('LaporanDataStokHarian.pdf');
    }

    public function cetakanalisisrls(){
        $date = date('Y-m-d h:i:s');
        $data = [];
        $bahan_baku = 0;
        $stokbulanan = StokBulanan::orderBy('bulan_tahun', 'ASC')->get();
        $cek = StokBulanan::count();
        $i = 1;
        if($cek > 0){
            foreach($stokbulanan as $row){
                $a = 0;
                $b = 0;
                $data += [$row->uniqid => [
                    "x" => 0,
                    "y" => 0,
                    "x2" => 0,
                    "xy" => 0,
                    "Y" => 0,
                ],
                "jmlhx" => 0,
                "jmlhy" => 0,
                "jmlhx2" => 0,
                "jmlhxy" => 0,
                "jmlhse" => 0,
                "RMSE" => 0,
                "pbulan" => 0,
                "p" => 0,
                ];
                $data["jmlhx"] += $i;
                $data["jmlhx2"] += pow($i, 2);
                $data[$row->uniqid]["x2"] += pow($i, 2);
                foreach($row->stok as $stok){
                    $data["jmlhy"] += $stok->bahan_baku;
                    if($stok->uniqid == $row->uniqid){
                        $data[$row->uniqid]["x"] = $i;
                        $data[$row->uniqid]["y"] += $stok->bahan_baku;
                        $data[$row->uniqid]["xy"] += $i * $stok->bahan_baku;
                    }
                }
                $data["jmlhxy"] += $data[$row->uniqid]["xy"];
                $i++;
            }
            $a = (($data["jmlhy"] * $data["jmlhx2"]) - ($data["jmlhx"] * $data["jmlhxy"])) / (($cek *($data["jmlhx2"])) - (pow($data["jmlhx"], 2)));
            $data[$row->uniqid]["Y"] = $a+($b*$i);
            $b = (($cek * $data["jmlhxy"]) - ($data["jmlhx"] * $data["jmlhy"])) / (($cek *($data["jmlhx2"])) - (pow($data["jmlhx"], 2)));
            $i = 1;
            foreach($stokbulanan as $row){
                $data[$row->uniqid]["Y"] = $a+($b*$i);
                $data[$row->uniqid]["error"] = $data[$row->uniqid]["y"] - $data[$row->uniqid]["Y"];
                $data[$row->uniqid]["squareerror"] = pow($data[$row->uniqid]["error"],2);
                $data["jmlhse"] += $data[$row->uniqid]["squareerror"];
                $data["RMSE"] = sqrt($data["jmlhse"]/$cek);
                $data["pbulan"] = $cek+1;
                $data["p"] = $a + ($b * $data["pbulan"]);
                $data["tt"] = $data["p"] + $data["RMSE"];
                $data["tr"] = $data["p"] - $data["RMSE"];
                $i++;
            }
        }
        $pdf = PDF::loadView('admin.analisisrls.cetak', compact('date','stokbulanan','data','cek'))->setPaper('A3', 'Landscape');
        return $pdf->stream('LaporanHasilAnalisis.pdf');
    }
    public function cetakterapkanx(Request $request){
        $date = date('Y-m-d h:i:s');
        $data = [];
        $awal = $request->awal;
        $akhir = $request->akhir;
        $semua = StokBulanan::orderBy('bulan_tahun', 'ASC')->get();
        $bahan_baku = 0;
        if($awal == $akhir){
            $stokbulanan = StokBulanan::where('bulan_tahun', $awal)->orderBy('bulan_tahun', 'ASC')->get();
            $cek = StokBulanan::where('bulan_tahun', $awal)->count();
            $i = 1;
            if($cek > 0){
                foreach($stokbulanan as $row){
                    $a = 0;
                    $b = 0;
                    $data += [$row->uniqid => [
                        "y" => 0,
                        "x2" => 0,
                        "xy" => 0,
                        "Y" => 0,
                    ],
                    "jmlhx" => 0,
                    "jmlhy" => 0,
                    "jmlhx2" => 0,
                    "jmlhxy" => 0,
                    "jmlhse" => 0,
                    "RMSE" => 0,
                    ];
                    $data["jmlhx"] += $i;
                    $data["jmlhx2"] += pow($i, 2);
                    $data[$row->uniqid]["x2"] += pow($i, 2);
                    foreach($row->stok as $stok){
                        $data["jmlhy"] += $stok->bahan_baku;
                        if($stok->uniqid == $row->uniqid){
                            $data[$row->uniqid]["x"] = $i;
                            $data[$row->uniqid]["y"] += $stok->bahan_baku;
                            $data[$row->uniqid]["xy"] += $i * $stok->bahan_baku;
                        }
                    }
                    $data["jmlhxy"] += $data[$row->uniqid]["xy"];
                    $i++;
                }
                $i = 1;
                foreach($stokbulanan as $row){
                    $data[$row->uniqid]["Y"] = $a+($b*$i);
                    $data[$row->uniqid]["error"] = $data[$row->uniqid]["y"] - $data[$row->uniqid]["Y"];
                    $data[$row->uniqid]["squareerror"] = pow($data[$row->uniqid]["error"],2);
                    $data["jmlhse"] += $data[$row->uniqid]["squareerror"];
                    $data["RMSE"] = sqrt($data["jmlhse"]/$cek);
                    $data["pbulan"] = $cek+1;
                    $data["p"] = $a + ($b * $data["pbulan"]);
                    $data["tt"] = $data["p"] + $data["RMSE"];
                    $data["tr"] = $data["p"] - $data["RMSE"];
                    $i++;
                }
            }
        }else{
            $stokbulanan = StokBulanan::where('bulan_tahun', '>=', $awal)->where('bulan_tahun', '<=', $akhir)->orderBy('bulan_tahun', 'ASC')->get();
            $cek = StokBulanan::where('bulan_tahun', '>=', $awal)->where('bulan_tahun', '<=', $akhir)->count();
            $i = 1;
            if($cek > 0){
                foreach($stokbulanan as $row){
                    $a = 0;
                    $b = 0;
                    $data += [$row->uniqid => [
                        "y" => 0,
                        "x2" => 0,
                        "xy" => 0,
                        "Y" => 0,
                    ],
                    "jmlhx" => 0,
                    "jmlhy" => 0,
                    "jmlhx2" => 0,
                    "jmlhxy" => 0,
                    "jmlhse" => 0,
                    "RMSE" => 0,
                    ];
                    $data["jmlhx"] += $i;
                    $data["jmlhx2"] += pow($i, 2);
                    $data[$row->uniqid]["x2"] += pow($i, 2);
                    foreach($row->stok as $stok){
                        $data["jmlhy"] += $stok->bahan_baku;
                        if($stok->uniqid == $row->uniqid){
                            $data[$row->uniqid]["x"] = $i;
                            $data[$row->uniqid]["y"] += $stok->bahan_baku;
                            $data[$row->uniqid]["xy"] += $i * $stok->bahan_baku;
                        }
                    }
                    $data["jmlhxy"] += $data[$row->uniqid]["xy"];
                    $i++;
                }
                $a = (($data["jmlhy"] * $data["jmlhx2"]) - ($data["jmlhx"] * $data["jmlhxy"])) / (($cek *($data["jmlhx2"])) - (pow($data["jmlhx"], 2)));
                $data[$row->uniqid]["Y"] = $a+($b*$i);
                $b = (($cek * $data["jmlhxy"]) - ($data["jmlhx"] * $data["jmlhy"])) / (($cek *($data["jmlhx2"])) - (pow($data["jmlhx"], 2)));
                $i = 1;
                foreach($stokbulanan as $row){
                    $data[$row->uniqid]["Y"] = $a+($b*$i);
                    $data[$row->uniqid]["error"] = $data[$row->uniqid]["y"] - $data[$row->uniqid]["Y"];
                    $data[$row->uniqid]["squareerror"] = pow($data[$row->uniqid]["error"],2);
                    $data["jmlhse"] += $data[$row->uniqid]["squareerror"];
                    $data["RMSE"] = sqrt($data["jmlhse"]/$cek);
                    $data["pbulan"] = $cek+1;
                    $data["p"] = $a + ($b * $data["pbulan"]);
                    $data["tt"] = $data["p"] + $data["RMSE"];
                    $data["tr"] = $data["p"] - $data["RMSE"];
                    $i++;
                }
            }
        }
        $pdf = PDF::loadView('admin.analisisrls.cetaks', compact('date','stokbulanan','data','semua','awal','akhir','cek'))->setPaper('A3', 'Landscape');
        return $pdf->stream('LaporanHasilAnalisis.pdf');
    }
}
