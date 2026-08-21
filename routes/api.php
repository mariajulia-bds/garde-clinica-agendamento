<?php

use App\Http\Controllers\FeriadoController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\DisponibilidadeController;
use Illuminate\Support\Facades\Route;


// Consulta os horários disponíveis para uma data.
Route::get('/available', [DisponibilidadeController::class, 'index']);


// Lista e cria os agendamentos.
Route::get('/appointments', [AgendamentoController::class, 'index']);
Route::post('/appointments', [AgendamentoController::class, 'store']);


// Retorna os feriados usados no calendário.
Route::get('/holidays', [FeriadoController::class, 'index'])
    ->name('api.feriados');


// Retorna as datas que já estão com todos os horários ocupados.
Route::get(
    '/unavailable-dates',
    [DisponibilidadeController::class, 'datasIndisponiveis']
)->name('api.datas-indisponiveis');


// Localiza uma consulta pelo código e telefone.
Route::get(
    '/appointments/{codigo}/{phone}',
    [AgendamentoController::class, 'show']
)->name('api.agendamentos.consultar');


// Cancela uma consulta existente.
Route::delete(
    '/appointments/{codigo}',
    [AgendamentoController::class, 'destroy']
)->name('api.agendamentos.cancelar');


// Altera a data e o horário de uma consulta.
Route::patch(
    '/appointments/{codigo}',
    [AgendamentoController::class, 'update']
)->name('api.agendamentos.reagendar');