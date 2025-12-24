<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function form(){
    return view('form');
    }
    public function proses(Request $request){
    $lokasi = $request->input('lokasi');
    $ketinggian = $request->input('Ketinggian Air');
    $Curah = $request->input('Curah Hujan');
    $Kelembapan = $request->input('Kelembapan Tanah');

    return view('hasil', compact('lokasi','Ketinggian Air','Curah Hujan','Kelembapan Tanah'));
    }
}
