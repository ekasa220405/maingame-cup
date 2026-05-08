<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

// Halaman Utama
Route::get('/', function () { return view('index'); });
Route::get('/bagan', function () { return view('bagan'); });

// API UNTUK SIMPAN DATA KE DATABASE
Route::post('/save-game', function (Request $request) {
    try {
        DB::table('maingame_data')->updateOrInsert(
            ['key' => $request->key],
            ['content' => $request->content, 'updated_at' => now()]
        );
        return response()->json(['status' => 'success']);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
});

// API UNTUK AMBIL DATA DARI DATABASE
Route::get('/load-game/{key}', function ($key) {
    $data = DB::table('maingame_data')->where('key', $key)->first();
    return response()->json($data);
});