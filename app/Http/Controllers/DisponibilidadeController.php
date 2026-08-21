<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Services\ServicoFeriado;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DisponibilidadeController extends Controller
{
    public function index(
        Request $request,
        ServicoFeriado $servicoFeriado
    ) {
        $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $data = Carbon::createFromFormat(
            'Y-m-d',
            $request->query('date')
        );

        // Não permite consultar horários de datas que já passaram.
        if ($data->isBefore(Carbon::today())) {
            return response()->json([
                'mensagem' => 'Não é possível agendar em uma data anterior à data atual.'
            ], 422);
        }

        // Os agendamentos ficam disponíveis somente até o final de 2026
        $dataLimite = Carbon::create(2026, 12, 31);

        if ($data->isAfter($dataLimite)) {
            return response()->json([
                'mensagem' => 'Os agendamentos estão disponíveis até dezembro de 2026.'
            ], 422);
        }

        if ($data->isWeekend()) {
            return response()->json([
                'mensagem' => 'Não é possível agendar aos finais de semana.'
            ], 422);
        }

        if ($servicoFeriado->ehFeriado($data->format('Y-m-d'))) {
            return response()->json([
                'mensagem' => 'Não é possível agendar em feriados.'
            ], 422);
        }

        // Monta os horários de atendimento das 08:00 às 18:00.
        $horariosDisponiveis = [];

        for ($hora = 8; $hora < 18; $hora++) {
            $horariosDisponiveis[] = sprintf('%02d:00', $hora);
        }

        // Se a consulta for para hoje, remove os horários que já passaram.
        if ($data->isToday()) {
            $agora = Carbon::now();

            $horariosDisponiveis = array_values(
                array_filter(
                    $horariosDisponiveis,
                    function ($horario) use ($data, $agora) {
                        $horarioConsulta = Carbon::createFromFormat(
                            'Y-m-d H:i',
                            $data->format('Y-m-d') . ' ' . $horario
                        );

                        return $horarioConsulta->isAfter($agora);
                    }
                )
            );
        }

        // Busca os horários que já possuem consulta agendada.
        $horariosOcupados = Appointment::where(
            'appointment_date',
            $data->format('Y-m-d')
        )
            ->where('status', 'scheduled')
            ->pluck('appointment_time')
            ->toArray();

        // Remove os horários ocupados da lista de horários disponíveis.
        $horariosDisponiveis = array_values(
            array_diff($horariosDisponiveis, $horariosOcupados)
        );

        return response()->json([
            'data' => $data->format('Y-m-d'),
            'horarios_disponiveis' => $horariosDisponiveis
        ]);
    }

    public function datasIndisponiveis()
    {
        // Considera indisponível a data que já possui os 10 horários ocupados.
        $datasIndisponiveis = Appointment::select('appointment_date')
            ->where('status', 'scheduled')
            ->groupBy('appointment_date')
            ->havingRaw('COUNT(*) >= 10')
            ->pluck('appointment_date')
            ->toArray();

        return response()->json([
            'datas_indisponiveis' => $datasIndisponiveis
        ]);
    }
}