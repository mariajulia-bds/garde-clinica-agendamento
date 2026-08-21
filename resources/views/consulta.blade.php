@extends('layouts.principal')

@section('titulo', 'Gerenciar Consulta')

@push('estilos')
    @vite('resources/css/paginas/consulta.css')
@endpush

@section('conteudo')

<section class="consulta">

    <div class="consulta__conteudo">

        <div class="consulta__card">

            <h1>Gerencie sua consulta</h1>

            <p id="texto-consulta">
                Informe o código recebido no momento do agendamento e confirme seus dados para acessar sua consulta.<br>
                Caso não tenha mais acesso ao código, entre em contato pelo telefone (27) 3333-9999.
            </p>

            <form id="formulario-consulta" class="formulario-consulta">

                <div class="formulario-consulta__campo">
                    <label for="codigo-consulta">Código da consulta</label>

                    <input
                        type="text"
                        id="codigo-consulta"
                        name="codigo"
                        placeholder="Ex: GC-ABC123"
                        maxlength="9"
                        autocomplete="off"
                        required
                    >
                </div>

                <div class="formulario-consulta__campo">
                    <label for="telefone-consulta">Telefone</label>

                    <input
                        type="tel"
                        id="telefone-consulta"
                        name="phone"
                        placeholder="(27) 99999-9999"
                        maxlength="15"
                        autocomplete="tel"
                        required
                    >
                </div>

                <button type="submit" class="botao-buscar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Acessar minha consulta
                </button>

            </form>

            <div id="mensagem-consulta" class="mensagem-consulta"></div>

            <div id="dados-consulta" class="dados-consulta" hidden>

                <div class="dados-consulta__cabecalho">
                    <h2>Sua consulta</h2>
                    <span id="status-consulta"></span>
                </div>

                <div class="dados-consulta__informacoes">

                    <div>
                        <span>Paciente</span>
                        <strong id="consulta-paciente"></strong>
                    </div>

                    <div>
                        <span>Data</span>
                        <strong id="consulta-data"></strong>
                    </div>

                    <div>
                        <span>Horário</span>
                        <strong id="consulta-horario"></strong>
                    </div>

                    <div>
                        <span>Código da consulta</span>
                        <strong id="consulta-codigo"></strong>
                    </div>

                </div>

                <div class="dados-consulta__acoes">

                    <button type="button" id="botao-reagendar" class="botao-reagendar">
                        <i class="fa-solid fa-calendar-days"></i>
                        Reagendar
                    </button>

                    <button type="button" id="botao-cancelar" class="botao-cancelar">
                        <i class="fa-solid fa-xmark"></i>
                        Cancelar consulta
                    </button>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- Modal de cancelamento --}}
<div
    class="modal fade modal-clinica modal-cancelamento"
    id="modalCancelarConsulta"
    tabindex="-1"
    aria-labelledby="modalCancelarConsultaTitulo"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modalCancelarConsultaTitulo">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Cancelar consulta
                </h2>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body">
                <p>Deseja realmente cancelar esta consulta?</p>
                <p class="mb-0">O horário será liberado para outro paciente.</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Voltar
                </button>

                <button type="button" id="confirmar-cancelamento" class="btn btn-danger">
                    Confirmar cancelamento
                </button>
            </div>

        </div>
    </div>
</div>


{{-- Modal de reagendamento --}}
<div
    class="modal fade modal-clinica modal-reagendamento"
    id="modalReagendarConsulta"
    tabindex="-1"
    aria-labelledby="modalReagendarConsultaTitulo"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modalReagendarConsultaTitulo">
                    <i class="fa-solid fa-calendar-days"></i>
                    Reagendar consulta
                </h2>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body">
                <p>Escolha uma nova data e horário para sua consulta.</p>

                <div class="formulario-consulta__campo">
                    <label for="nova-data">Nova data</label>

                    <input
                        type="text"
                        id="nova-data"
                        placeholder="Selecione uma nova data"
                        autocomplete="off"
                    >
                </div>

                <div class="reagendamento__horarios">
                    <p id="mensagem-reagendamento">
                        Escolha uma data para visualizar os horários disponíveis.
                    </p>

                    <div id="horarios-reagendamento" class="horarios-disponiveis"></div>
                </div>

                <input type="hidden" id="novo-horario">

                <div id="mensagem-erro-reagendamento" class="mensagem-consulta"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Voltar
                </button>

                <button type="button" id="confirmar-reagendamento" class="btn btn-primary" disabled>
                    Confirmar reagendamento
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
    @vite('resources/js/paginas/consulta.js')
@endpush