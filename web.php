<?php

use Illuminate\Support\Facades\Route;

// Route Default (yang ada di image_6410a0.png)
Route::get('/', function () {
    return view('welcome');
});

// --- 3 Route Mengembalikan String Biasa ---
Route::get('/halo', function () {
    return 'Halo selamat kamu menjadi teman saya.';
});

Route::get('/tentang', function () {
    return 'Ini adalah post5.';
});

Route::get('/kontak', function () {
    return 'Hubungi saya di no08xxxxxxxx';
});

// --- 2 Route Mengembalikan String dengan Parameter ---
Route::get('/user/{nama}', function ($nama) {
    return 'Halo, ' . $nama . '! Selamat datang .';
});

Route::get('/jualan/{item}', function ($baju) {
    return 'halo saya jualan baju loh: ' . $baju;
});
