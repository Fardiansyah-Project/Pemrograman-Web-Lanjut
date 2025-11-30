<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(){
        $data = Mahasiswa::all();
        return view('Mahasiswa.index', compact('data'));
    }

    public function create(){
        return view('Mahasiswa.create');
    }

    public function store(Request $request){
        $data = new Mahasiswa();
        $data->nim_mhs = $request->nim_mhs;
        $data->nm_mhs = $request->nm_mhs;
        $data->prodi = $request->prodi;
        $data->semester = $request->semester;
        $data->email = $request->email;
        $data->no_hp = $request->no_hp;
        $data->save();

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan: ');
    }
}
