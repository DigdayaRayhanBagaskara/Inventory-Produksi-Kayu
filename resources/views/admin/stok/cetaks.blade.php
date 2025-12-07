<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

    <title>Laporan Data Stok Harian</title>
</head>

<body>

    <div class="header text-center align-middle">
        <h4>Laporan Data Stok Harian</h4>
        <h4>Inventory PT. Asia Forestama</h4>
        <hr>
        <div>
        <h5 class="text-left">Perbulan : {{\Carbon\Carbon::create($stokbulanan->bulan_tahun)->format('M - Y')}} <p class="text-right">Dicetak pertanggal : {{\Carbon\Carbon::create($date)->format('H:i:s, D | d F Y')}}</p></h5>
        </div>
    </div>
    <table class="table">
                <thead class="thead-dark">
                    <tr>
                        <th class="text-center align-middle" rowspan="2">No</th>
                        <th class="text-center align-middle" rowspan="2">Tanggal</th>
                        <th class="text-center align-middle" rowspan="2">Stok Bahan Baku Digunakan (m3)</th>
                        <th class="text-center align-middle" colspan="3">Hasil Produksi</th>
                        <th class="text-center align-middle" rowspan="2">Keterangan</th>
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
    <div class="table-responsive">
        <!-- <br>
        <div class="float-right mt-3 mr-5">
            <p>Pekanbaru, {{date('H:i:s, D | d F Y')}}</p>
        </div> -->

        <!-- Optional JavaScript -->
        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
            integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"
            integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous">
        </script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"
            integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous">
        </script>
</body>

</html>
