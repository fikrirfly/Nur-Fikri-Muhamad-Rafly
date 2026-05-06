<?php

use App\Http\Controllers\BangunanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ROUTE UTAMA (khusus tiap method)
Route::get('/', function () {
    return redirect()->route('bangunan.index');
});

Route::resource('bangunan', BangunanController::class);   
Route::get('/kosan', function () {
    return 'INI HALAMAN LOGIN';
});

Route::post('/kosan', function () {
    return 'INI PROSES LOGIN (POST)';
});

Route::put('/kosan', function () {
    return 'INI UPDATE DATA (PUT)';
});

Route::patch('/kosan', function () {
    return 'INI UPDATE SEBAGIAN (PATCH)';
});

Route::delete('/kosan', function () {
    return 'INI HAPUS DATA (DELETE)';
});


// ROUTE UNTUK TEST SEMUA METHOD DI BROWSER
// Route::any('/test-kosan', function (Request $request) {

//     $method = $request->method();

//     if ($method == 'GET') {
//         return 'INI HALAMAN LOGIN';
//     } elseif ($method == 'POST') {
//         return 'INI PROSES LOGIN';
//     } elseif ($method == 'PUT') {
//         return 'INI UPDATE DATA';
//     } elseif ($method == 'PATCH') {
//         return 'INI UPDATE SEBAGIAN';
//     } elseif ($method == 'DELETE') {
//         return 'INI HAPUS DATA';
//     } else {
//         return 'METHOD TIDAK DIKENAL';
//     }

// });