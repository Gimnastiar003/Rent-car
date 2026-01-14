<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Mobil;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            // total uang diterima (ambil yang SELESAI saja)
            'totalTransaksi' => Transaksi::where('status', 'SELESAI')->sum('total'),

            // jumlah mobil
            'totalMobil' => Mobil::count(),

            // jumlah user terdaftar
            'totalUsers' => User::count(),
        ]);
    }
}
