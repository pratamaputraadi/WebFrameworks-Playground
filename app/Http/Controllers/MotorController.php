<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class MotorController extends Controller
{
    public function create(){
        return view('tambah-motor');
    }
    public function store(Request $request){
        $validasiData = $request->validate([
            'merk' => 'required|max:255',
            'jenis' => 'required|max:255',
            'cc' => 'required|max:255',
        ]);

        Motor::create($validasiData);
        return redirect()->route('home')->with('success', 'Data motor berhasil ditambahkan!');
    }
}
