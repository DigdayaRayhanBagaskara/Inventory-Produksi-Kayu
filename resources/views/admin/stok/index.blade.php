@extends('admin.template.main')

@section('breadcrumb','Data Stok')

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
                        <a href="/admin/stok/create" style="border-radius:10px;" class=" btn btn-primary mb-3">Tambah Data</a>
                    </td>
                    <td style="float: right;">
                        <a href="/admin/cetakstokbulanan" target="blank" style="border-radius:10px;"
                            class="btn btn-primary mb-3">Cetak</a>
                    </td>
                </tr>
            </table>
            <table class="table">
                <thead class="thead-dark">
                    <tr>
                        <th class="text-center align-middle" rowspan="2">No</th>
                        <th class="text-center align-middle" rowspan="2">Bulan/Tahun</th>
                        <th class="text-center align-middle" rowspan="2">Stok Bahan Baku Digunakan (m3)</th>
                        <th class="text-center align-middle" colspan="3">Hasil Produksi</th>
                        <th class="text-center align-middle" rowspan="2">Sisa Bahan Baku (m3) <br> (Potongan Rusak/Repair)</th>
                        <th class="text-center align-middle" rowspan="2">Aksi</th>
                    </tr>
                    <tr>
                        <th class="text-center align-middle" >3P</th>
                        <th class="text-center align-middle" >5P</th>
                        <th class="text-center align-middle" >Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokbulanan as $row)
                    <tr>
                    <?php
                            $total = $data[$row->uniqid]['hasil3p'] + $data[$row->uniqid]['hasil5p'];
                            $sisa = $data[$row->uniqid]['bahan_baku'] - $total;
                        ?>
                        <td class="text-center align-middle">{{$loop->iteration}}</td>
                        <td class="text-center align-middle">{{\Carbon\Carbon::create($row->bulan_tahun)->format('M - Y')}}</td>
                        <td class="text-center align-middle">{{$data[$row->uniqid]['bahan_baku']}}</td>
                        <td class="text-center align-middle">{{$data[$row->uniqid]['hasil3p']}}</td>
                        <td class="text-center align-middle">{{$data[$row->uniqid]['hasil5p']}}</td>
                        <td class="text-center align-middle">{{$total}}</td>
                        
                        <td class="text-center align-middle">{{$sisa}}</td>
                        <td class="text-center align-middle">
                        <form action="/admin/stok/{{$row->id}}" method="post">
                                @method('delete')
                                @csrf
                                <!-- <a href="/admin/stok/{{$row->id}}/edit" style="border-radius:10px;" data-toogle="tooltip" title="edit" class="btn btn-warning"><i class="fas fa-edit"></i></a> -->
                                <a href="/admin/stok/{{$row->id}}" style="border-radius:10px;" data-toogle="tooltip" title="detail" class="btn btn-success"><i class="fas fa-eye"></i></a>
                                <!-- <button class="btn btn-danger" style="border-radius:10px;" type="submit" data-toggle="tooltip" title="Hapus!" onclick="return confirm('Yakin data ini ingin di hapus?')"><i class="fas fa-trash"></i></button> -->
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
