<?php

namespace App\Http\Controllers;

use App\Models\Merc;
use App\Models\Bmw;

class DataController extends Controller
{
    public function index()
    {
        $dataMerc = Merc::all();
        $dataBmw = Bmw::all();
        
        // Mengirim data ke file view bernama 'data_view'
        return view('data_view', compact('dataMerc', 'dataBmw'));
    }
}