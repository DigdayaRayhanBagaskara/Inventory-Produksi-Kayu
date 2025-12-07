@extends('admin.template.main')

@section('breadcrumb','Data Stok')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Tambah Data') }}</div>

                <div class="card-body">
                    <form method="POST" action="/admin/stok/{{$stok->id}}">
                        @method('PATCH')
                        @csrf
                        <div class="form-group row">
                            <label for="tanggal"
                                class="col-md-4 col-form-label text-md-right">{{ __('Tanggal') }}</label>

                            <div class="col-md-6">
                                <input id="tanggal" type="date"
                                    class="form-control @error('tanggal') is-invalid @enderror" name="tanggal"
                                    value="{{ $stok->tanggal }}" required autocomplete="tanggal" autofocus>

                                @error('tanggal')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="bahan_baku"
                                class="col-md-4 col-form-label text-md-right">{{ __('Stok Bahan Baku') }}</label>

                            <div class="col-md-6">
                                <input id="bahan_baku" type="text"
                                    class="form-control @error('bahan_baku') is-invalid @enderror" name="bahan_baku"
                                    value="{{ $stok->bahan_baku }}" required autocomplete="bahan_baku" autofocus>

                                @error('bahan_baku')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="hasil3p"
                                class="col-md-4 col-form-label text-md-right">{{ __('Yang Digunakan :') }}</label>
                        </div>
                        <div class="form-group row">
                            <label for="hasil3p"
                                class="col-md-4 col-form-label text-md-right">{{ __('Hasil Produksi 3p') }}</label>

                            <div class="col-md-6">
                                <input id="hasil3p" type="text"
                                    class="form-control @error('hasil3p') is-invalid @enderror" name="hasil3p"
                                    value="{{ $stok->hasil3p }}" required autocomplete="hasil3p" autofocus>

                                @error('hasil3p')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="hasil5p"
                                class="col-md-4 col-form-label text-md-right">{{ __('Hasil Produksi 5p') }}</label>

                            <div class="col-md-6">
                                <input id="hasil5p" type="text"
                                    class="form-control @error('hasil5p') is-invalid @enderror" name="hasil5p"
                                    value="{{ $stok->hasil5p }}" required autocomplete="hasil5p" autofocus>

                                @error('hasil5p')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="keterangan"
                                class="col-md-4 col-form-label text-md-right">{{ __('Keterangan') }}</label>

                            <div class="col-md-6">
                                <select id="keterangan" type="text"
                                    class="form-control @error('keterangan') is-invalid @enderror" name="keterangan"
                                    value="{{ old('keterangan') }}" required autocomplete="keterangan" autofocus>
                                    <option value="{{$stok->keterangan}}">{{$stok->keterangan}}</option>
                                    <option value="kerja">kerja</option>
                                    <option value="libur">libur</option>
                                </select>
                                @error('keterangan')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <a href="/admin/stok/{{$id}}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
