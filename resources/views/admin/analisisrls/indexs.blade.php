@extends('admin.template.main')

@section('breadcrumb','Analisis RLS')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-sm-12 card p-4 shadow">
            @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{session('status')}}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif
            <table>
                <tr>
                    <td style="float: left;">
                        <form method="POST" action="/admin/terapkanx">
                            @csrf
                            <div class="form-group row">
                                <label for="awal" class="col-form-label text-md-right">{{ __('Tentukan x :') }}</label>
                                <div class="ml-2 mr-2">
                                    <select id="awal" type="date"
                                        class="form-control @error('awal') is-invalid @enderror" name="awal"
                                        value="{{ old('awal') }}" required autocomplete="awal" autofocus>
                                        <option value="{{$awal}}">{{\Carbon\Carbon::create($awal)->format('M - Y')}}
                                        </option>
                                        @foreach($semua as $row)
                                        <option value="{{$row->bulan_tahun}}">
                                            {{\Carbon\Carbon::create($row->bulan_tahun)->format('M - Y')}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <label for="akhir" class="col-form-label text-md-right">{{ __('s/d') }}</label>
                                <div class="ml-2">
                                    <select id="akhir" type="date"
                                        class="form-control @error('akhir') is-invalid @enderror" name="akhir"
                                        value="{{ old('akhir') }}" required autocomplete="akhir" autofocus>
                                        <option value="{{$akhir}}">{{\Carbon\Carbon::create($akhir)->format('M - Y')}}
                                        </option>
                                        @foreach($semua as $row)
                                        <option value="{{$row->bulan_tahun}}">
                                            {{\Carbon\Carbon::create($row->bulan_tahun)->format('M - Y')}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary ml-2">Terapkan</button>
                                <a href="/admin/analisisrls" class="btn btn-warning ml-2">Hapus</a>
                            </div>
                        </form>
                    </td>
                    <td style="float: right;">
                    <form method="POST" target="blank" action="/admin/cetakterapkanx">
                            @csrf
                            <div class="form-group row">
                                <input id="awal" type="hidden"
                                    class="form-control @error('awal') is-invalid @enderror" name="awal"
                                    value="{{$awal}}" required autocomplete="awal" autofocus>
                                <input id="akhir" type="hidden"
                                    class="form-control @error('akhir') is-invalid @enderror" name="akhir"
                                    value="{{$akhir}}" required autocomplete="akhir" autofocus>
                                <button type="submit" class="btn btn-primary">Cetak</button>
                            </div>
                        </form>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="col-form-label text-md-right">Maka x : {{$cek}}</label>
                    </td>
                </tr>
            </table>
            <table class="table">
                <thead class="thead-dark">
                    <tr>
                        <th class="text-center align-middle">No</th>
                        <th class="text-center align-middle">Waktu</th>
                        <th class="text-center align-middle">Bulan ke-(x)</th>
                        <th class="text-center align-middle">Stok Bahan Baku Digunakan (y)</th>
                        <th class="text-center align-middle">x<sup>2</sup></th>
                        <th class="text-center align-middle">xy</th>
                        <th class="text-center align-middle">Peramalan (Y)</th>
                        <th class="text-center align-middle">Error (y-Y)</th>
                        <th class="text-center align-middle">Square Error <br> (y-Y)<sup>2</sup> </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokbulanan as $row)
                    <tr>
                        <td class="text-center align-middle">{{$loop->iteration}}</td>
                        <td class="text-center align-middle">
                            {{\Carbon\Carbon::create($row->bulan_tahun)->format('M - Y')}}</td>
                        <td class="text-center align-middle">{{$loop->iteration}}</td>
                        <td class="text-center align-middle">{{$data[$row->uniqid]['y']}}</td>
                        <td class="text-center align-middle">{{$data[$row->uniqid]['x2']}}</td>
                        <td class="text-center align-middle">{{$data[$row->uniqid]['xy']}}</td>
                        <td class="text-center align-middle">{{$data[$row->uniqid]['Y']}}</td>
                        <td class="text-center align-middle">{{$data[$row->uniqid]['error']}}</td>
                        <td class="text-center align-middle">{{$data[$row->uniqid]['squareerror']}}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td class="text-center align-middle" colspan="2">Total : </td>
                        <td class="text-center align-middle"> {{$data['jmlhx']}} </td>
                        <td class="text-center align-middle"> {{$data['jmlhy']}} </td>
                        <td class="text-center align-middle"> {{$data['jmlhx2']}} </td>
                        <td class="text-center align-middle"> {{$data['jmlhxy']}} </td>
                    </tr>
                </tbody>
            </table>
            <div class="row">
                <div class="col-sm-6">
                    <table class="table mt-2">
                        <tr class="table-primary">
                            <th class="text-center align-middle">Perkiraan Stok Bulan ke - {{$data["pbulan"]}}</th>
                            <th class="text-center align-middle">{{$data["p"]}}</th>
                        </tr>
                        <tr class="table-success">
                            <th class="text-center align-middle">Perkiraan Stok Tertinggi</th>
                            <th class="text-center align-middle">{{$data["tt"]}}</th>
                        </tr>
                        <tr class="table-warning">
                            <th class="text-center align-middle">Perkiraan Stok Terendah</th>
                            <th class="text-center align-middle">{{$data["tr"]}}</th>
                        </tr>
                    </table>
                </div>
                <div class="col-sm-4 ml-3">
                    <table class="table mt-2">
                        <thead class="thead-dark">
                            <tr>
                                <th class="text-center align-middle">Total SE</th>
                                <th class="text-center align-middle">RMSE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center align-middle">{{$data["jmlhse"]}}</td>
                                <td class="text-center align-middle">{{$data["RMSE"]}}</td>
                            </tr>
                        </tbody>
                    </table>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection
