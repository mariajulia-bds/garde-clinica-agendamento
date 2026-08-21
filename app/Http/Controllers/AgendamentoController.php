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

        // Salva o telefone somente com números.
        $telefone = preg_replace('/\D/', '', $request->phone);
        $nome = trim($request->patient_name);

        // A mesma pessoa não pode manter duas consultas ativas.
        $agendamentoExistente = Appointment::where('patient_name', $nome)
            ->where('phone', $telefone)
            ->where('status', 'scheduled')
            ->first();

        if ($agendamentoExistente) {
            return response()->json([
                'mensagem' => 'Já existe uma consulta agendada para estes dados.',
                'codigo' => 'AGENDAMENTO_EXISTENTE'
            ], 409);
        }

        $data = Carbon::createFromFormat('Y-m-d', $request->appointment_date);

        if ($data->isBefore(Carbon::today())) {
            return response()->json([
                'mensagem' => 'Não é possível agendar em uma data anterior à data atual.'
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

        $horarioOcupado = Appointment::where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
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

        $telefone = preg_replace('/\D/', '', $phone);

        // O código e o telefone precisam pertencer ao mesmo agendamento.
        $agendamento = Appointment::where('codigo_agendamento', $codigo)
            ->where('phone', $telefone)
            ->first();

        if (!$agendamento) {
            return response()->json([
                'mensagem' => 'Códigoss ou telefone inválido.'
            ], 404);
        }

        return response()->json([
            'agendamento' => $agendamento
        ]);
    }

    public function find(Request $request)
    {
        $request->validate([
            'patient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
        ]);
        
        $telefone = preg_replace('/\D/', '', $request->phone);
        $nome = trim($request->patient_name);

        // Usado quando a pessoa tenta criar outro agendamento com os mesmos dados.
        $agendamento = Appointment::where('patient_name', $nome)
            // ->where('phone', $telefone)
            ->where('status', 'scheduled')
            ->first();

        if (!$agendamento) {
            return response()->json([
                'mensagem' => 'Os dados informados não correspondem a uma consulta agendada.'
            ], 404);
        }

        return response()->json([
            'mensagem' => 'Consulta localizada com sucesso.',
            'agendamento' => $agendamento
        ]);
    }

    public function update(Request $request, string $codigo, ServicoFeriado $servicoFeriado)
    {
        $request->validate([
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],
        ]);

        $agendamento = Appointment::where('codigo_agendamento', $codigo)->first();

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

        $data = Carbon::createFromFormat('Y-m-d', $request->appointment_date);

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

        // Ignora a própria consulta na verificação do novo horário.
        $horarioOcupado = Appointment::where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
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
        $agendamento = Appointment::where('codigo_agendamento', $codigo)->first();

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