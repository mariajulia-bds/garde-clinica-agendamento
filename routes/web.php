<?php

use Illuminate\Support\Facades\Route;

Route::prefix('gardeclinica')->group(function () {

    Route::get('/', function () {
        return view('inicio');
    })->name('index');

    Route::get('/agendamento', function () {
        return view('agendamento');
    })->name('agendamento');

    Route::get('/consulta', function () {
        return view('consulta');
    })->name('consulta');

});