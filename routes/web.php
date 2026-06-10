<?php

use Illuminate\Support\Facades\Route;
use App\Models\Merc;
use App\Models\Bmw;
use App\Http\Controllers\DataController;

Route::get('/', function () {
    $dataMerc = Merc::all();
    $dataBmw = Bmw::all();
    
    // Kita tampilkan keduanya sekaligus untuk mengetes
    return [
        'data_merc' => $dataMerc,
        'data_bmw' => $dataBmw
    ];
});

Route::get('/', [DataController::class, 'index']);