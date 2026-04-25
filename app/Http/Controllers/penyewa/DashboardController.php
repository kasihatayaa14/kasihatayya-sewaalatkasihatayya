<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('zonaPenyewa.dashboard.Penyewa', [
            'total' => 0,
            'selesai' => 0,
            'tunggakan' => 0
        ]);
    }
}