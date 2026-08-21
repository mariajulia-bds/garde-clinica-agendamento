<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Services\ServicoFeriado;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AgendamentoController extends Controller
{
    public function index()
    {
        $agendamentos = Appointment::all();

        return response()->json([
            'agendamentos' => $agendamentos
        ]);
    }

    public function store(Request $request, ServicoFeriado $servicoFeriado)
    {
        $request->validate([
            'patient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],
        ]);

        // Mantém o telefone somente com números.
        $telefone = preg_replace('/\D/', '', $request->phone);
        $nome = trim($request->patient_name);

        // Verifica se a pessoa já possui uma consulta ativa.
        $agendamentoExistente = Appointment::where('patient_name', $nome)
            ->where('phone', $telefone)
            ->where('status', 'scheduled')
            ->first();

        if ($agendamentoExistente) {
            return response()->json([
                'mensagem' => 'Você já possui uma consulta agendada.',
                'codigo' => 'AGENDAMENTO_EXISTENTE',
                'agendamento' => $agendamentoExistente
            ], 409);
        }

        $data = Carbon::createFromFormat(
            'Y-m-d',
            $request->appointment_date
        );

        if ($data->isBefore(Carbon::today())) {
            return response()->json([
                'mensagem' => 'Não é possível agendar em uma data anterior à data atual.'
            ], 422);
        }

        // Os agendamentos ficam disponíveis somente até o final de 2026.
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

        $horariosPermitidos = [];

        for ($hora = 8; $hora < 18; $hora++) {
            $horariosPermitidos[] = sprintf('%02d:00', $hora);
        }

        if (!in_array($request->appointment_time, $horariosPermitidos)) {
            return response()->json([
                'mensagem' => 'Horário inválido.'
            ], 422);
        }

        // Para agendamentos no mesmo dia, bloqueia horários que já passaram.
        if ($data->isToday()) {
            $horarioAgendamento = Carbon::createFromFormat(
                'Y-m-d H:i',
                $request->appointment_date . ' ' . $request->appointment_time
            );

            if ($horarioAgendamento->isPast()) {
                return response()->json([
                    'mensagem' => 'Não é possível agendar em um horário que já passou.'
                ], 422);
            }
        }

        $horarioOcupado = Appointment::where(
            'appointment_date',
            $request->appointment_date
        )
            ->where(
                'appointment_time',
                $request->appointment_time
            )
            ->where('status', 'scheduled')
            ->exists();

        if ($horarioOcupado) {
            return response()->json([
                'mensagem' => 'Este horário já está ocupado.'
            ], 422);
        }

        $codigoAgendamento = 'GC-' . Str::upper(Str::random(6));

        $agendamento = Appointment::create([
            'codigo_agendamento' => $codigoAgendamento,
            'patient_name' => $nome,
            'phone' => $telefone,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
        ]);

        return response()->json([
            'mensagem' => 'Agendamento criado com sucesso.',
            'agendamento' => $agendamento
        ], 201);
    }

    public function show(string $codigo, string $phone)
    {
        // Remove a máscara antes de comparar com o telefone salvo.
        $telefone = preg_replace('/\D/', '', $phone);

        // Código e telefone precisam pertencer à mesma consulta.
        $agendamento = Appointment::where('codigo_agendamento', $codigo)
            ->where('phone', $telefone)
            ->first();

        if (!$agendamento) {
            return response()->json([
                'mensagem' => 'Código ou telefone inválido.'
            ], 404);
        }

        return response()->json([
            'agendamento' => $agendamento
        ]);
    }

    public function update(
        Request $request,
        string $codigo,
        ServicoFeriado $servicoFeriado
    ) {
        $request->validate([
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],
        ]);

        $agendamento = Appointment::where(
            'codigo_agendamento',
            $codigo
        )->first();

        if (!$agendamento) {
            return response()->json([
                'mensagem' => 'Consulta não encontrada.'
            ], 404);
        }

        if ($agendamento->status === 'cancelled') {
            return response()->json([
                'mensagem' => 'Não é possível reagendar uma consulta cancelada.'
            ], 422);
        }

        $data = Carbon::createFromFormat(
            'Y-m-d',
            $request->appointment_date
        );

        if ($data->isBefore(Carbon::today())) {
            return response()->json([
                'mensagem' => 'Não é possível reagendar para uma data anterior à data atual.'
            ], 422);
        }

        $dataLimite = Carbon::create(2026, 12, 31);

        if ($data->isAfter($dataLimite)) {
            return response()->json([
                'mensagem' => 'Os agendamentos estão disponíveis até dezembro de 2026.'
            ], 422);
        }

        if ($data->isWeekend()) {
            return response()->json([
                'mensagem' => 'Não é possível reagendar para finais de semana.'
            ], 422);
        }

        if ($servicoFeriado->ehFeriado($data->format('Y-m-d'))) {
            return response()->json([
                'mensagem' => 'Não é possível reagendar para feriados.'
            ], 422);
        }

        $horariosPermitidos = [];

        for ($hora = 8; $hora < 18; $hora++) {
            $horariosPermitidos[] = sprintf('%02d:00', $hora);
        }

        if (!in_array($request->appointment_time, $horariosPermitidos)) {
            return response()->json([
                'mensagem' => 'Horário inválido.'
            ], 422);
        }

        // Para reagendamentos no mesmo dia, bloqueia horários que já passaram.
        if ($data->isToday()) {
            $horarioAgendamento = Carbon::createFromFormat(
                'Y-m-d H:i',
                $request->appointment_date . ' ' . $request->appointment_time
            );

            if ($horarioAgendamento->isPast()) {
                return response()->json([
                    'mensagem' => 'Não é possível reagendar para um horário que já passou.'
                ], 422);
            }
        }

        // Ignora a própria consulta na verificação do novo horário.
        $horarioOcupado = Appointment::where(
            'appointment_date',
            $request->appointment_date
        )
            ->where(
                'appointment_time',
                $request->appointment_time
            )
            ->where('status', 'scheduled')
            ->where('id', '!=', $agendamento->id)
            ->exists();

        if ($horarioOcupado) {
            return response()->json([
                'mensagem' => 'Este horário já está ocupado.'
            ], 422);
        }

        $agendamento->update([
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time
        ]);

        return response()->json([
            'mensagem' => 'Consulta reagendada com sucesso.',
            'agendamento' => $agendamento
        ]);
    }

    public function destroy(string $codigo)
    {
        $agendamento = Appointment::where(
            'codigo_agendamento',
            $codigo
        )->first();

        if (!$agendamento) {
            return response()->json([
                'mensagem' => 'Consulta não encontrada.'
            ], 404);
        }

        if ($agendamento->status === 'cancelled') {
            return response()->json([
                'mensagem' => 'Esta consulta já foi cancelada.'
            ], 422);
        }

        $agendamento->update([
            'status' => 'cancelled'
        ]);

        return response()->json([
            'mensagem' => 'Consulta cancelada com sucesso.',
            'agendamento' => $agendamento
        ]);
    }
}