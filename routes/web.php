<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('kliens', \App\Http\Controllers\KlienController::class);
Route::resource('paketwos', \App\Http\Controllers\PaketWOController::class);
Route::resource('vendors', \App\Http\Controllers\VendorController::class);
Route::resource('pemesanans', \App\Http\Controllers\PemesananController::class);
Route::resource('pemesananVendors', \App\Http\Controllers\PemesananVendorController::class);