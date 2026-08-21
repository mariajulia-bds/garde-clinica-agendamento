<?php

use App\Http\Controllers\FeriadoController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\DisponibilidadeController;
use Illuminate\Support\Facades\Route;

Route::get('/available', [DisponibilidadeController::class, 'index']);

Route::get('/appointments', [AgendamentoController::class, 'index']);
Route::post('/appointments', [AgendamentoController::class, 'store']);
Route::get('/holidays', [FeriadoController::class, 'index'])
    ->name('api.feriados');

Route::get(
    '/unavailable-dates',
    [DisponibilidadeController::class, 'datasIndisponiveis']
)->name('api.datas-indisponiveis');

Route::get(
    '/appointments/{codigo}/{telefone?}',
    [AgendamentoController::class, 'show']
)->name('api.agendamentos.consultar');

Route::delete(
    '/appointments/{codigo}',
    [AgendamentoController::class, 'destroy']
)->name('api.agendamentos.cancelar');

Route::post(
    '/appointments/find',
    [AgendamentoController::class, 'find']
)->name('api.agendamentos.localizar');

Route::patch(
    '/appointments/{codigo}',
    [AgendamentoController::class, 'update']
)->name('api.agendamentos.reagendar');
