import { Modal } from 'bootstrap';

import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.min.css';

import { Portuguese } from 'flatpickr/dist/l10n/pt.js';

const formularioConsulta = document.getElementById('formulario-consulta');
const campoCodigo = document.getElementById('codigo-consulta');
const campoTelefone = document.getElementById('telefone-consulta');
const mensagemConsulta = document.getElementById('mensagem-consulta');
const textoConsulta = document.getElementById('texto-consulta');

const dadosConsulta = document.getElementById('dados-consulta');

const consultaPaciente = document.getElementById('consulta-paciente');
const consultaData = document.getElementById('consulta-data');
const consultaHorario = document.getElementById('consulta-horario');
const consultaCodigo = document.getElementById('consulta-codigo');
const statusConsulta = document.getElementById('status-consulta');

const botaoReagendar = document.getElementById('botao-reagendar');
const botaoCancelar = document.getElementById('botao-cancelar');

const botaoConfirmarCancelamento = document.getElementById('confirmar-cancelamento');
const elementoModalCancelar = document.getElementById('modalCancelarConsulta');
const modalCancelar = new Modal(elementoModalCancelar);

const novaData = document.getElementById('nova-data');
const novoHorario = document.getElementById('novo-horario');
const horariosReagendamento = document.getElementById('horarios-reagendamento');
const mensagemReagendamento = document.getElementById('mensagem-reagendamento');
const botaoConfirmarReagendamento = document.getElementById('confirmar-reagendamento');

const elementoModalReagendar = document.getElementById('modalReagendarConsulta');
const modalReagendar = new Modal(elementoModalReagendar);


// Máscara do telefone
function aplicarMascaraTelefone(campo) {
    campo.addEventListener('input', function () {
        let telefone = campo.value.replace(/\D/g, '');

        telefone = telefone.substring(0, 11);

        if (telefone.length > 10) {
            telefone = telefone.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
        } else if (telefone.length > 6) {
            telefone = telefone.replace(/^(\d{2})(\d{4})(\d{0,4})$/, '($1) $2-$3');
        } else if (telefone.length > 2) {
            telefone = telefone.replace(/^(\d{2})(\d+)/, '($1) $2');
        } else if (telefone.length > 0) {
            telefone = telefone.replace(/^(\d{0,2})/, '($1');
        }

        campo.value = telefone;
    });
}

aplicarMascaraTelefone(campoTelefone);


// Exibe os dados da consulta
function exibirConsulta(agendamento) {
    consultaPaciente.textContent = agendamento.patient_name;
    consultaData.textContent = formatarData(agendamento.appointment_date);
    consultaHorario.textContent = agendamento.appointment_time;
    consultaCodigo.textContent = agendamento.codigo_agendamento;

    if (agendamento.status === 'scheduled') {
        statusConsulta.textContent = 'Agendada';
        statusConsulta.className = 'status-agendada';

        botaoReagendar.hidden = false;
        botaoCancelar.hidden = false;
    } else {
        statusConsulta.textContent = 'Cancelada';
        statusConsulta.className = 'status-cancelada';

        botaoReagendar.hidden = true;
        botaoCancelar.hidden = true;
    }

    formularioConsulta.hidden = true;
    textoConsulta.hidden = true;
    mensagemConsulta.hidden = true;
    dadosConsulta.hidden = false;
}


// Abre direto a consulta quando vem da tela de agendamento
const agendamentoSalvo = sessionStorage.getItem('consulta_agendamento');

if (agendamentoSalvo) {
    const agendamento = JSON.parse(agendamentoSalvo);

    sessionStorage.removeItem('consulta_agendamento');

    exibirConsulta(agendamento);

    mensagemConsulta.hidden = false;
    mensagemConsulta.textContent =
        'Você já possui uma consulta agendada. Confira os dados abaixo.';
}


// Busca a consulta pelo código e telefone
formularioConsulta.addEventListener('submit', async function (evento) {
    evento.preventDefault();

    mensagemConsulta.textContent = '';
    mensagemConsulta.hidden = false;

    const codigo = campoCodigo.value.trim().toUpperCase();
    const telefone = campoTelefone.value.trim();

    if (!codigo || !telefone) {
        mensagemConsulta.textContent = 'Informe o código da consulta e o telefone.';
        return;
    }

    const phone = encodeURIComponent(telefone);

    const resposta = await fetch(
        `/api/appointments/${codigo}/${phone}`
    );

    const dados = await resposta.json();

    if (!resposta.ok) {
        mensagemConsulta.textContent =
            dados.mensagem ?? 'Não foi possível localizar a consulta.';

        dadosConsulta.hidden = true;
        return;
    }

    exibirConsulta(dados.agendamento);
});


// Abre o modal de cancelamento
botaoCancelar.addEventListener('click', function () {
    modalCancelar.show();
});


// Cancela a consulta
botaoConfirmarCancelamento.addEventListener('click', async function () {
    const codigo = consultaCodigo.textContent;

    const resposta = await fetch(`/api/appointments/${codigo}`, {
        method: 'DELETE',

        headers: {
            'Accept': 'application/json'
        }
    });

    const dados = await resposta.json();

    if (!resposta.ok) {
        modalCancelar.hide();

        mensagemConsulta.hidden = false;
        mensagemConsulta.textContent =
            dados.mensagem ?? 'Não foi possível cancelar a consulta.';

        return;
    }

    modalCancelar.hide();

    statusConsulta.textContent = 'Cancelada';
    statusConsulta.className = 'status-cancelada';

    botaoReagendar.hidden = true;
    botaoCancelar.hidden = true;

    mensagemConsulta.hidden = false;
    mensagemConsulta.textContent =
        dados.mensagem ?? 'Consulta cancelada com sucesso.';
});


// Abre o modal de reagendamento
botaoReagendar.addEventListener('click', function () {
    novaData.value = '';
    novoHorario.value = '';

    horariosReagendamento.innerHTML = '';
    mensagemReagendamento.textContent =
        'Escolha uma data para visualizar os horários disponíveis.';

    botaoConfirmarReagendamento.disabled = true;

    modalReagendar.show();
});


// Configura o calendário do reagendamento
async function configurarCalendarioReagendamento() {
    const respostaFeriados = await fetch('/api/holidays');
    const respostaDatas = await fetch('/api/unavailable-dates');

    if (!respostaFeriados.ok || !respostaDatas.ok) {
        return;
    }

    const dadosFeriados = await respostaFeriados.json();
    const dadosDatas = await respostaDatas.json();

    flatpickr(novaData, {
        locale: Portuguese,
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
        minDate: 'today',
        maxDate: '2026-12-31',

        disable: [
            function (data) {
                return data.getDay() === 0 || data.getDay() === 6;
            },

            ...dadosFeriados.feriados,
            ...dadosDatas.datas_indisponiveis
        ]
    });
}

configurarCalendarioReagendamento();


// Busca os horários da nova data
novaData.addEventListener('change', async function () {
    const dataSelecionada = novaData.value;

    if (!dataSelecionada) {
        return;
    }

    horariosReagendamento.innerHTML = '';
    novoHorario.value = '';
    botaoConfirmarReagendamento.disabled = true;

    mensagemReagendamento.textContent = 'Buscando horários disponíveis...';

    const resposta = await fetch(`/api/available?date=${dataSelecionada}`);
    const dados = await resposta.json();

    if (!resposta.ok) {
        mensagemReagendamento.textContent =
            dados.mensagem ?? 'Não foi possível consultar os horários.';

        return;
    }

    mensagemReagendamento.textContent = 'Selecione um horário:';

    dados.horarios_disponiveis.forEach(function (horario) {
        const botaoHorario = document.createElement('button');

        botaoHorario.type = 'button';
        botaoHorario.textContent = horario;
        botaoHorario.classList.add('botao-horario');

        botaoHorario.addEventListener('click', function () {
            document
                .querySelectorAll('#horarios-reagendamento .botao-horario')
                .forEach(function (botao) {
                    botao.classList.remove('selecionado');
                });

            botaoHorario.classList.add('selecionado');

            novoHorario.value = horario;
            botaoConfirmarReagendamento.disabled = false;
        });

        horariosReagendamento.appendChild(botaoHorario);
    });
});


// Confirma o reagendamento
botaoConfirmarReagendamento.addEventListener('click', async function () {
    const codigo = consultaCodigo.textContent;
    const data = novaData.value;
    const horario = novoHorario.value;

    if (!data || !horario) {
        return;
    }

    const resposta = await fetch(`/api/appointments/${codigo}`, {
        method: 'PATCH',

        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },

        body: JSON.stringify({
            appointment_date: data,
            appointment_time: horario
        })
    });

    const dados = await resposta.json();

    if (!resposta.ok) {
        mensagemReagendamento.textContent =
            dados.mensagem ?? 'Não foi possível reagendar a consulta.';

        return;
    }

    consultaData.textContent =
        formatarData(dados.agendamento.appointment_date);

    consultaHorario.textContent =
        dados.agendamento.appointment_time;

    modalReagendar.hide();

    botaoReagendar.hidden = true;
    botaoCancelar.hidden = true;

    mensagemConsulta.hidden = false;
    mensagemConsulta.textContent =
        dados.mensagem ?? 'Consulta reagendada com sucesso.';
});


// Converte a data para o formato brasileiro
function formatarData(data) {
    const partes = data.split('-');

    return `${partes[2]}/${partes[1]}/${partes[0]}`;
}