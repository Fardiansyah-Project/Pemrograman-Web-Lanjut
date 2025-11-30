@extends('layouts.base')
@section('title')
    Produk
@endsection
@section('content')
    <div class="d-flex mt-5 justify-content-between mb-3">
        <div class="card-header">
            <h1 class="text-center" class="mt-3">Data Produk</h1>
        </div>
        <div class="text-header d-flex align-items-center">
            <a href="{{ url('/products/create') }}" class="btn btn-outline-primary">Tambah Data</a>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    
    <table class="table table-warning table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td colspan="1">{{ $loop->iteration }}.</td>
                    <td>{{ $item->kode_produk }}</td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ url('products/edit/' . $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('products.destroy', $item->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button href="#" class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
