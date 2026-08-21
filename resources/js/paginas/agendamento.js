import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.min.css';

import { Portuguese } from 'flatpickr/dist/l10n/pt.js';
import { Modal } from 'bootstrap';

const campoData = document.getElementById('data');
const campoTelefone = document.getElementById('telefone');
const formulario = document.getElementById('formulario-agendamento');

const areaHorarios = document.getElementById('horarios-disponiveis');
const mensagemHorarios = document.getElementById('mensagem-horarios');
const mensagemAgendamento = document.getElementById('mensagem-agendamento');

const horarioSelecionado = document.getElementById('horario-selecionado');
const botaoConfirmar = document.getElementById('botao-confirmar');

const elementoModal = document.getElementById('modalConfirmacao');
const modalPaciente = document.getElementById('modal-paciente');
const modalData = document.getElementById('modal-data');
const modalHorario = document.getElementById('modal-horario');
const modalCodigo = document.getElementById('modal-codigo');

const elementoModalAgendamentoExistente = document.getElementById('modalAgendamentoExistente');
const modalAgendamentoExistente = new Modal(elementoModalAgendamentoExistente);

const confirmarNome = document.getElementById('confirmar-nome');
const confirmarTelefone = document.getElementById('confirmar-telefone');
const botaoVerConsulta = document.getElementById('botao-ver-consulta');
const mensagemAgendamentoExistente = document.getElementById('mensagem-agendamento-existente');


// Aplica a máscara no telefone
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
aplicarMascaraTelefone(confirmarTelefone);


// Configura o calendário com feriados e datas sem horários disponíveis
async function configurarCalendario() {
    const respostaFeriados = await fetch('/api/holidays');
    const respostaDatas = await fetch('/api/unavailable-dates');

    if (!respostaFeriados.ok || !respostaDatas.ok) {
        console.error('Não foi possível carregar as datas do calendário.');
        return;
    }

    const dadosFeriados = await respostaFeriados.json();
    const dadosDatas = await respostaDatas.json();

    const feriados = dadosFeriados.feriados;
    const datasIndisponiveis = dadosDatas.datas_indisponiveis;

    flatpickr(campoData, {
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

            ...feriados,
            ...datasIndisponiveis
        ]
    });
}

configurarCalendario();


// Busca os horários disponíveis da data selecionada
campoData.addEventListener('change', async function () {
    const dataSelecionada = campoData.value;

    if (!dataSelecionada) {
        return;
    }

    areaHorarios.innerHTML = '';
    horarioSelecionado.value = '';
    botaoConfirmar.disabled = true;

    mensagemAgendamento.textContent = '';
    mensagemHorarios.textContent = 'Buscando horários disponíveis...';

    const resposta = await fetch(`/api/available?date=${dataSelecionada}`);
    const dados = await resposta.json();

    if (!resposta.ok) {
        mensagemHorarios.textContent =
            dados.mensagem ?? 'Não foi possível consultar os horários.';

        return;
    }

    mensagemHorarios.textContent = 'Selecione um horário:';

    dados.horarios_disponiveis.forEach(function (horario) {
        const botaoHorario = document.createElement('button');

        botaoHorario.type = 'button';
        botaoHorario.textContent = horario;
        botaoHorario.classList.add('botao-horario');

        botaoHorario.addEventListener('click', function () {
            document.querySelectorAll('.botao-horario').forEach(function (botao) {
                botao.classList.remove('selecionado');
            });

            botaoHorario.classList.add('selecionado');

            horarioSelecionado.value = horario;
            botaoConfirmar.disabled = false;
        });

        areaHorarios.appendChild(botaoHorario);
    });
});


// Envia o agendamento para a API
formulario.addEventListener('submit', async function (evento) {
    evento.preventDefault();

    mensagemAgendamento.textContent = '';

    const nome = document.getElementById('nome').value;
    const telefone = campoTelefone.value;
    const data = campoData.value;
    const horario = horarioSelecionado.value;

    if (!horario) {
        mensagemAgendamento.textContent = 'Selecione um horário antes de confirmar.';
        mensagemAgendamento.style.display = 'block';
        mensagemAgendamento.style.color = 'red';

        return;
    }

    const resposta = await fetch('/api/appointments', {
        method: 'POST',

        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },

        body: JSON.stringify({
            patient_name: nome,
            phone: telefone,
            appointment_date: data,
            appointment_time: horario
        })
    });

    const dados = await resposta.json();

    if (!resposta.ok) {
        if (dados.codigo === 'AGENDAMENTO_EXISTENTE') {
            mensagemAgendamento.textContent = '';
            mensagemAgendamento.style.display = 'none';

            confirmarNome.value = '';
            confirmarTelefone.value = '';
            mensagemAgendamentoExistente.textContent = '';

            modalAgendamentoExistente.show();
            return;
        }

        mensagemAgendamento.textContent =
            dados.mensagem ?? 'Não foi possível realizar o agendamento.';

        mensagemAgendamento.style.display = 'block';
        mensagemAgendamento.style.color = 'red';

        return;
    }

    // Preenche os dados da consulta confirmada
    modalPaciente.textContent = dados.agendamento.patient_name;
    modalData.textContent = formatarData(dados.agendamento.appointment_date);
    modalHorario.textContent = dados.agendamento.appointment_time;
    modalCodigo.textContent = dados.agendamento.codigo_agendamento;

    const modalConfirmacao = new Modal(elementoModal);

    modalConfirmacao.show();

    formulario.reset();
    areaHorarios.innerHTML = '';

    mensagemHorarios.textContent =
        'Escolha uma data para visualizar os horários disponíveis.';

    horarioSelecionado.value = '';
    botaoConfirmar.disabled = true;
});


// Localiza a consulta existente pelos dados confirmados
botaoVerConsulta.addEventListener('click', async function () {
    const nome = confirmarNome.value.trim();
    const telefone = confirmarTelefone.value.trim();

    mensagemAgendamentoExistente.textContent = '';

    if (!nome || !telefone) {
        mensagemAgendamentoExistente.textContent = 'Informe seu nome completo e telefone.';
        return;
    }

    const resposta = await fetch('/api/appointments/find', {
        method: 'POST',

        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },

        body: JSON.stringify({
            patient_name: nome,
            phone: telefone
        })
    });

    const dados = await resposta.json();

    if (!resposta.ok) {
        mensagemAgendamentoExistente.textContent =
            dados.mensagem ?? 'Não foi possível localizar sua consulta.';

        return;
    }

    const codigo = dados.agendamento.codigo_agendamento;

    window.location.href = `/gardeclinica/consulta?codigo=${encodeURIComponent(codigo)}`;
});


// Converte Y-m-d para d/m/Y
function formatarData(data) {
    const partes = data.split('-');

    return `${partes[2]}/${partes[1]}/${partes[0]}`;
}