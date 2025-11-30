<?php

namespace App\Http\Controllers;

use App\Models\ProdukModel;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $data = ProdukModel::all();

        return view('produk.index', compact('data'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $codeProuduct = "P00" . rand(1, 9999);
        $data = new ProdukModel();
        $data->kode_produk = $codeProuduct;
        $data->nama_produk = $request->nama_produk;
        $data->harga = $request->harga;
        $data->deskripsi = $request->deskripsi;
        $data->save();

        return redirect()->route('products.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = ProdukModel::findOrFail($id);

        return view('produk.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        // $codeProuduct = "P00" . rand(1, 9999);
        $data = ProdukModel::findOrFail($id);
        // $data->kode_produk = $codeProuduct;
        $data->nama_produk = $request->nama_produk;
        $data->harga = $request->harga;
        $data->deskripsi = $request->deskripsi;
        $data->update();

        return redirect()->route('products.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        $data = ProdukModel::findOrFail($id);
        $data->delete();

        return redirect()->route('products.index')->with('success', 'Data berhasil dihapus');
    }
}
