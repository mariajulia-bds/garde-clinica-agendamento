<?php

use Illuminate\Support\Facades\Route;


// Agrupa as páginas da clínica no mesmo endereço.
Route::prefix('gardeclinica')->group(function () {

    // Página inicial da clínica.
    Route::get('/', function () {
        return view('inicio');
    })->name('index');


    // Página para realizar um novo agendamento.
    Route::get('/agendamento', function () {
        return view('agendamento');
    })->name('agendamento');


    // Página para consultar e gerenciar uma consulta.
    Route::get('/consulta', function () {
        return view('consulta');
    })->name('consulta');

});