@extends('layouts.base')
@section('title')
    Halaman Form Produk
@endsection
@section('content')
    <div class="card mt-3">
        <h3 class="text-center mt-3">Tambah Produk</h3>
        <form action="{{ route('products.store') }}" method="post">
            @csrf
            {{-- <div class="mb-3">
                <label for="kode_produk" class="form-label">Kode Produk</label>
                <input type="text" class="form-control" id="kode_produk" name="kode_produk" autocomplete="False" />
            </div> --}}
            <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama_produk" name="nama_produk" autocomplete="off" />
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" autocomplete="off" />
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" id="deskripsi" rows="5">
                </textarea>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Tambah</button>
                <a href="{{ url('/products') }}" class="btn btn-warning">Kembali</a>
            </div>
        </form>
    </div>
@endsection
