<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ServicoFeriado
{
    // Busca os feriados
    public function buscarFeriados(): array
    {
        $response = Http::get(
            'https://date.nager.at/api/v3/PublicHolidays/2026/BR'
        );

        return $response->json();
    }


    // Retorna somente as datas dos feriados.
    public function buscarDatasFeriados(): array
    {
        $feriados = $this->buscarFeriados();

        $datas = [];

        foreach ($feriados as $feriado) {
            $datas[] = $feriado['date'];
        }

        return $datas;
    }


    // Verifica se a data informada é um feriado.
    public function ehFeriado(string $data): bool
    {
        $feriados = $this->buscarFeriados();

        foreach ($feriados as $feriado) {
            if ($feriado['date'] === $data) {
                return true;
            }
        }

        return false;
    }
}