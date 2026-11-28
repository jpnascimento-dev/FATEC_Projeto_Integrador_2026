<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fairy-teacher.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/welcome.css') }}">
    <title>Bem vindo! - FairyTeacher</title>
</head>

<body>
    @include('templates.components.shop-navbar')

    <main id="inicio">
        <section class="conteudo">
            <div class="etiqueta">FairyTeacher!</div>

            <h1>
                Olá, seja muito
                <span>bem-vindo(a)!</span>
            </h1>

            <p class="descricao">
                Explore as opções de cursos disponíveis
                e entre na aventura do aprendizado!
            </p>

            <a href="{{ route('shop') }}" class="btn-primario">
                <div class="botoes">
                    Visualizar cursos
                </div>
            </a>
        </section>

        <div class="icon" aria-label="Livro decorativo">📚</div>

    </main>

    @include('templates.components.shop-footer')

</body>

</html>