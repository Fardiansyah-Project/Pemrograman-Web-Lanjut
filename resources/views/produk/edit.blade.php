@extends('layouts.base')
@section('title')
    Edit Data Produk
@endsection
@section('content')
    <div class="card mt-3">
        <h3 class="text-center mt-3">Perbarui Data</h3>
        <form action="{{ route('products.update', $data->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama_produk" name="nama_produk" autocomplete="off" value="{{ $data->nama_produk }}" />
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" autocomplete="off" value="{{ $data->harga }}" />
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" id="deskripsi" cols="30" rows="5" autocomplete="off">
                    {{ $data->deskripsi}}
                </textarea>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ url('/products') }}" class="btn btn-warning">Kembali</a>
            </div>
        </form>
    </div>
@endsection
