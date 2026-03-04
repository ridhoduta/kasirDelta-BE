<?php

use Illuminate\Support\Facades\Route;

use App\Models\Ukuran;
use App\Models\BarangUkuran;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

Route::get('/', function () {
    return redirect('/app');
});

// React SPA handler
Route::get('app/{any?}', function () {
    return File::get(public_path('react/index.html'));
})->where('any', '.*');

// Route::get('/', function () {
//     return view('welcome');
// });
// // Route::get('/test', function () {
// //     dd('test');
// // });
// Route::get('/barang', function () {
//     return response()->json(Barang::all());
// });

// Route::get('/ukuran', function () {
//     return response()->json(Ukuran::all());
// });

// Route::get('/barang-ukuran', function () {
//     return response()->json(
//         BarangUkuran::with(['barang', 'ukuran'])->get()
//     );
// });
