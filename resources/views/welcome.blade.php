@extends('layouts.base')
@section('title')
    Dashboard 
@endsection
@section('content')
    <div class="container">
        <h1>Dashboard Produk</h1>
        <div class="flex">
            <a href="{{ url('/products')}}" class="btn btn-primary">Lihat Data</a>
        </div>
    </div>
@endsection
