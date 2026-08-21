<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('estilos')
</head>

<body>

    <header class="cabecalho">
        <div class="cabecalho__marca">
            <i class="fa-solid fa-heart-pulse fa-lg"></i>
            <span>Garde Clínica</span>
        </div>

        <nav class="cabecalho__menu">
            @if (Route::currentRouteName() === 'index')
                <a class="cabecalho__link" href="{{ route('consulta') }}">
                    <i class="fa-regular fa-calendar-check"></i>
                    <span>Gerenciar consulta</span>
                </a>
            @else
                <a class="cabecalho__link" href="{{ route('index') }}">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Voltar ao início</span>
                </a>
            @endif
        </nav>
    </header>

    <main>
        @yield('conteudo')
    </main>

    <footer class="rodape">
        <p>Sistema de Agendamento Médico</p>
    </footer>

    @stack('scripts')

</body>

</html>