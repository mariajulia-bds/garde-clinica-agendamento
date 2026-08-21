<?php

namespace App\Http\Controllers;

use App\Services\ServicoFeriado;

class FeriadoController extends Controller
{
    public function index(ServicoFeriado $servicoFeriado)
    {
         // Busca somente as datas dos feriados para enviar ao calendário
        $feriados = $servicoFeriado->buscarDatasFeriados();

        $dados = [
            'feriados' => $feriados
        ];

        return response()->json($dados);
    }
}