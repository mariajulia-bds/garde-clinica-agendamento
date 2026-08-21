<?php

namespace App\Http\Controllers;

use App\Services\ServicoFeriado;

class FeriadoController extends Controller
{
    public function index(ServicoFeriado $servicoFeriado)
    {
        $feriados = $servicoFeriado->buscarDatasFeriados();

        $dados = [
            'feriados' => $feriados
        ];

        return response()->json($dados);
    }
}