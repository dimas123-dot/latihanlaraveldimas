<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $nama = 'Dimas Khairul Asyraf';
    return view('partials.home', compact('nama'));
});
route::get('/halo', function () {
    return view('halo');
});
route::get('/salam', function () {
    return 'Asslamu_alaikum';
});
Route::get('/tes', [App\Http\Controllers\TesController::class, 'index']);
// Route untuk  belajar blade template
Route::get('/tentang', function () {
    return view('partials.tentang');
});
Route ::get('/layanan', function () {
    $layanan = ['Web Development', 'Web Design', 'SEO'];
    return view('partials.layanan', compact('layanan'));
});