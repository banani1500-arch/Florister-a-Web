<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/servicios', function () {
    return view('servicios');
})->name('servicios');

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

Route::get('/flores', function () {
    return view('flores');
})->name('flores');

Route::get('/celebraciones', function () {
    return view('celebraciones');
})->name('celebraciones');

Route::get('/funerales', function () {
    return view('funerales');
})->name('funerales');

Route::get('/ramos', function () {
    return view('ramos');
})->name('ramos');

Route::get('/centros', function () {
    return view('centros');
})->name('centros');

Route::get('/pantasydeco', function () {
    return view('plantasydeco');
})->name('plantasydeco');

Route::get('/personalizaciones', function () {
    return view('personalizaciones');
})->name('personalizaciones');


