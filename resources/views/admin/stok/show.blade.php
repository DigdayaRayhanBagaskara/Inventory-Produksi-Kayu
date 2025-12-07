@extends('admin.template.main')

@section('breadcrumb','Data Stok')

@section('content')
<div class="container">
    <div class="row">
        <h4>Perbulan : {{\Carbon\Carbon::create($stokbulanan->bulan_tahun)->format('M - Y')}}</h4>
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
                        <a href="/admin/stok" class=" btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>
                    </td>
                    <td style="float: right;">
                        <form method="POST" target="blank" action="/admin/cetakstokharian">
                            @csrf
                            <div class="form-group row">
                                <input id="id" type="hidden"
                                    class="form-control @error('id') is-invalid @enderror" name="id"
                                    value="{{$id}}" required autocomplete="id" autofocus>
                                <button type="submit" class="btn btn-primary">Cetak</button>
                            </div>
                        </form>
                    </td>
                </tr>
            </table>
            <table class="table">
                <thead class="thead-dark">
                    <tr>
                        <th class="text-center align-middle" rowspan="2">No</th>
                        <th class="text-center align-middle" rowspan="2">Tanggal</th>
                        <th class="text-center align-middle" rowspan="2">Stok Bahan Baku Digunakan (m3)</th>
                        <th class="text-center align-middle" colspan="3">Hasil Produksi</th>
                        <th class="text-center align-middle" rowspan="2">Keterangan</th>
                        <th class="text-center align-middle" rowspan="2">Aksi</th>
                    </tr>
                    <tr>
                        <th class="text-center align-middle" >3P</th>
                        <th class="text-center align-middle" >5P</th>
                        <th class="text-center align-middle" >Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stok as $row)
                    <tr>
                        <td class="text-center align-middle">{{$loop->iteration}}</td>
                        <td class="text-center align-middle">{{\Carbon\Carbon::create($row->tanggal)->format('d-m-Y')}}</td>
                        <td class="text-center align-middle">{{$row->bahan_baku}}</td>
                        <td class="text-center align-middle">{{$row->hasil3p}}</td>
                        <td class="text-center align-middle">{{$row->hasil5p}}</td>
                        <td class="text-center align-middle">{{$row->total}}</td>
                        <?php
                            $sisa = $row['bahan_baku'] - $row['total'];
                        ?>
                        <td class="text-center align-middle">{{$row->keterangan}}</td>
                        <td class="text-center align-middle">
                        <form action="/admin/stok/{{$row->id}}" method="post">
                                @method('delete')
                                @csrf
                                <a href="/admin/stok/{{$row->id}}/edit" style="border-radius:10px;" data-toogle="tooltip" title="edit" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                                <button class="btn btn-danger" style="border-radius:10px;" type="submit" data-toggle="tooltip" title="Hapus!" onclick="return confirm('Yakin data ini ingin di hapus?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    <tr>
                        <td class="text-center align-middle" colspan="2">Total :</td>
                        <td class="text-center align-middle">{{$bahan_baku}}</td>
                        <td class="text-center align-middle">{{$hasil3p}}</td>
                        <td class="text-center align-middle">{{$hasil5p}}</td>
                        <td class="text-center align-middle">{{$total}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
