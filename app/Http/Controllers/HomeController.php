<?php

namespace App\Http\Controllers;

use App\Models\Motor; // 1. Import Model Motor
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $motors = Motor::all();
        $data = "Selamat Datang di Halaman Home";
        return view('home', [
            'data' => $data,
            'motors' => $motors
        ]);
    }
}

