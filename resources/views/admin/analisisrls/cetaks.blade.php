<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

    <title>Laporan Hasil Analisis</title>
</head>

<body>

    <div class="header text-center align-middle">
        <h4>Laporan Hasil Analisis</h4>
        <h4>Inventory PT. Asia Forestama</h4>
        <hr>
        <div>
            <p class="text-right">Dicetak pertanggal : {{\Carbon\Carbon::create($date)->format('H:i:s, D | d F Y')}}</p>
        </div>
    </div>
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
                <div class="col-sm-6 ">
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
