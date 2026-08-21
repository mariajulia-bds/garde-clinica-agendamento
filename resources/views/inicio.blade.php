@extends('layouts.principal')

@section('titulo', 'Garde Clínica')

@push('estilos')
    @vite('resources/css/paginas/index.css')
@endpush

@section('conteudo')

<section class="apresentacao">

    <div class="apresentacao__conteudo">

        <h1 class="titulo-saude">
            <span class="titulo-saude__sua">
                Sua
            </span>

            <span class="titulo-saude__linha">
                <strong>saúde</strong>
                <small>é nossa</small>
            </span>

            <span class="titulo-saude__prioridade">
                prioridade
            </span>
        </h1>

        <h2 class="apresentacao__subtitulo">
            Garde Clínica
        </h2>

        <p class="apresentacao__texto">
            <strong>
            Na Garde Clínica, acreditamos que cuidar da saúde começa
            com um atendimento próximo, acolhedor e acessível.
            Nosso propósito é oferecer uma experiência simples e segura,
            colocando o bem-estar de cada paciente em primeiro lugar.
            </strong>
        </p>

        <p class="apresentacao__texto">
            <strong>
            Atualmente, contamos com atendimento em clínica geral,
            oferecendo uma avaliação cuidadosa para acompanhar sua saúde
            e orientar os próximos passos quando necessário.
            </strong>
        </p>

        <a
            href="/gardeclinica/agendamento"
            class="botao-agendar"
    >
            <i class="fa-solid fa-calendar-check"></i>
            Agendar consulta
        </a>

    </div>

</section>
<script>
    document.getElemnteById("icoHome").style.display='none';
</script>

@endsection