# Garde Clínica - Agendamento de Consultas

Sistema web para agendamento de consultas médicas, desenvolvido com PHP e Laravel.

O sistema permite que o paciente consulte os horários disponíveis, realize um agendamento e posteriormente consulte, reagende ou cancele sua consulta.

## Funcionalidades

- Agendamento de consultas com Clínico Geral
- Atendimento das 08:00 às 18:00, com horários de 1 hora
- Bloqueio de finais de semana
- Bloqueio de feriados nacionais
- Bloqueio de horários já ocupados
- Bloqueio de datas e horários que já passaram
- Consulta de agendamento por código e telefone
- Reagendamento de consultas
- Cancelamento de consultas
- Identificação de paciente que já possui consulta agendada

## Tecnologias utilizadas

- PHP
- Laravel
- SQLite
- Blade
- JavaScript
- CSS
- Bootstrap
- Vite
- Flatpickr
- Font Awesome

## API de feriados

Os feriados nacionais são consultados através da API Nager.Date.

Ano utilizado no projeto: 2026  
País: Brasil

## Endpoints principais

### Consultar horários disponíveis

```http
GET /api/available?date=YYYY-MM-DD
```

### Criar agendamento

```http
POST /api/appointments
```

### Listar agendamentos

```http
GET /api/appointments
```

### Consultar uma consulta

```http
GET /api/appointments/{codigo}/{phone}
```

### Reagendar uma consulta

```http
PATCH /api/appointments/{codigo}
```

### Cancelar uma consulta

```http
DELETE /api/appointments/{codigo}
```

## Regras de agendamento

Os atendimentos são realizados de segunda a sexta-feira.

Os horários disponíveis são:

```text
08:00
09:00
10:00
11:00
12:00
13:00
14:00
15:00
16:00
17:00
```

Não é permitido realizar agendamentos:

- Aos finais de semana
- Em feriados
- Em datas anteriores à data atual
- Em horários que já passaram
- Em horários que já possuem uma consulta agendada

Cada paciente pode possuir apenas uma consulta ativa por vez.

## Executando o projeto

Clone o repositório e acesse a pasta do projeto.

Instale as dependências do PHP:

```bash
composer install
```

Instale as dependências do frontend:

```bash
npm install
```

Crie o arquivo de ambiente:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Execute as migrations:

```bash
php artisan migrate
```

Inicie o Laravel:

```bash
php artisan serve
```

Em outro terminal, execute o Vite:

```bash
npm run dev
```

## Configuração de horário

O projeto utiliza o fuso horário:

```env
APP_TIMEZONE=America/Sao_Paulo
```

Essa configuração é utilizada para validar corretamente datas e horários dos agendamentos.