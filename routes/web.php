<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;

Route::get('/sensor', [SensorController:: class, 'form']);
Route::POST('/proses', [SensorController:: class, 'proses']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return view('tentang', ['tujuan' => 'Pemantauan Banjir', 'lokasi' => 'Dayeuhkolot, Baleendah, Majalaya', 'teknologi' => 'Sensor KeAnggian Air, Curah Hujan,
Kelembapan Tanah']);
});

Route::get('/home', function () {
    return 'Selamat Datang di SmartFlood Bandung-Sistem Peringatan Dini Banjir
Berbasis IoT';
})->name('home.page');
