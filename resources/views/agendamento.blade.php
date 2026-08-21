@extends('layouts.principal')

@section('titulo', 'Agendar Consulta')

@push('estilos')
    @vite('resources/css/paginas/agendamento.css')
@endpush

@section('conteudo')

<section class="agendamento">

    <div class="agendamento__conteudo">

        <div class="agendamento__formulario">

            <h1>Agende sua consulta com Clínico Geral</h1>

            <p>Preencha seus dados e escolha a melhor data para o atendimento.</p>

            {{-- Formulário de agendamento --}}
            <form id="formulario-agendamento" class="formulario-agendamento">

                <div class="formulario-agendamento__campo">
                    <label for="nome">Nome completo</label>

                    <input
                        type="text"
                        id="nome"
                        name="patient_name"
                        placeholder="Digite seu nome completo"
                        required
                    >
                </div>

                <div class="formulario-agendamento__campo">
                    <label for="telefone">Telefone / WhatsApp</label>

                    <input
                        type="tel"
                        id="telefone"
                        name="phone"
                        placeholder="(27) 99999-9999"
                        maxlength="15"
                        autocomplete="tel"
                        required
                    >
                </div>

                <div class="formulario-agendamento__campo">
                    <label for="data">Data da consulta</label>

                    <input
                        type="text"
                        id="data"
                        name="appointment_date"
                        placeholder="Selecione uma data"
                        autocomplete="off"
                        required
                    >
                </div>


                {{-- Horários disponíveis para a data escolhida --}}
                <div class="formulario-agendamento__horarios">
                    <h2>Horários disponíveis</h2>

                    <p id="mensagem-horarios">
                        Escolha uma data para visualizar os horários disponíveis.
                    </p>

                    <div
                        id="horarios-disponiveis"
                        class="horarios-disponiveis"
                    ></div>
                </div>

                <input
                    type="hidden"
                    id="horario-selecionado"
                    name="appointment_time"
                >

                <div
                    id="mensagem-agendamento"
                    class="mensagem-agendamento"
                ></div>

                <button
                    type="submit"
                    id="botao-confirmar"
                    class="botao-confirmar"
                    disabled
                >
                    <i class="fa-solid fa-calendar-check"></i>
                    Confirmar agendamento
                </button>

            </form>

        </div>

    </div>

</section>


{{-- Mostra os dados depois que o agendamento é criado --}}
<div
    class="modal fade modal-clinica modal-confirmacao"
    id="modalConfirmacao"
    tabindex="-1"
    aria-labelledby="modalConfirmacaoTitulo"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h2
                        class="modal-title fs-5"
                        id="modalConfirmacaoTitulo"
                    >
                        <i class="fa-solid fa-circle-check"></i>
                        Consulta agendada com sucesso!
                    </h2>

                    <p class="modal-agendamento__subtitulo">
                        Seu atendimento com Clínico Geral foi confirmado.
                    </p>
                </div>
            </div>

            <div class="modal-body">

                <div class="modal-agendamento__dados">

                    <div>
                        <span>Paciente</span>
                        <strong id="modal-paciente">-</strong>
                    </div>

                    <div>
                        <span>Data</span>
                        <strong id="modal-data">-</strong>
                    </div>

                    <div>
                        <span>Horário</span>
                        <strong id="modal-horario">-</strong>
                    </div>

                </div>

                <div class="modal-agendamento__codigo">

                    <div>
                        <span>Código da consulta</span>
                        <strong id="modal-codigo">-</strong>
                    </div>

                    <p>
                        Guarde este código para cancelar ou reagendar sua consulta.
                    </p>

                </div>

            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-primary"
                    data-bs-dismiss="modal"
                >
                    Ok
                </button>
            </div>

        </div>

    </div>
</div>

@endsection

@push('scripts')
    @vite('resources/js/paginas/agendamento.js')
@endpush