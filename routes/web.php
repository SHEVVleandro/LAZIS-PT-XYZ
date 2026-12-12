<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('lazis');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/program/pendidikan', function () {
    return view('program.pendidikan');
});

Route::get('/program/kesehatan', function () {
    return view('program.kesehatan');
});

Route::get('/program/ekonomi', function () {
    return view('program.ekonomi');
});

Route::get('/program/dakwah', function () {
    return view('program.dakwah');
});

Route::get('/program/kemanusiaan', function () {
    return view('program.kemanusiaan');
});

Route::get('/kalkulator', function () {
    return view('kalkulator');
});

Route::get('/donasi', function () {
    return view('donasi');
});

// Redirect /rekening -> /donasi (same page now)
Route::get('/rekening', function () {
    return redirect('/donasi#rekening');
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/berita', function () {
    return view('berita');
});

Route::get('/berita/penyaluran', function () {
    return view('berita.penyaluran');
});

Route::get('/berita/donasi/zakat-maal', function () {
    return view('berita.donasi', ['kategori' => 'Zakat Maal']);
});

Route::get('/berita/donasi/infaq', function () {
    return view('berita.donasi', ['kategori' => 'Infaq']);
});

Route::get('/berita/donasi/sedekah', function () {
    return view('berita.donasi', ['kategori' => 'Sedekah']);
});

Route::get('/berita/donasi/pendidikan', function () {
    return view('berita.donasi', ['kategori' => 'Pendidikan']);
});

Route::get('/berita/donasi/kesehatan', function () {
    return view('berita.donasi', ['kategori' => 'Kesehatan']);
});
