<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description ?? 'VORTEX Fit - treinamento, aulas e acompanhamento profissional.' }}">
    <title>{{ $title ?? 'VORTEX Fit' }}</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('academy.css') }}">
</head>
<body class="academy-page">
    <header class="site-header">
        <nav class="nav academy-nav" aria-label="Menu principal">
            <a class="brand" href="{{ route('home') }}" aria-label="VORTEX início">
                <img src="{{ asset('LOGO ACADEMIA VORTEX.png') }}" alt="Logo VORTEX Fit">
            </a>
            <div class="academy-links">
                <a href="{{ route('home') }}">Início</a>
                <a href="{{ route('professores.index') }}">Professores</a>
                <a href="{{ route('modalidades.index') }}">Modalidades</a>
                <a href="{{ route('planos.index') }}">Planos</a>
                <a href="{{ route('aulas.index') }}">Aulas</a>
                <a href="{{ route('imc') }}">IMC</a>
                <a href="{{ route('alunos.index') }}">Cadastros</a>
                <a href="{{ session()->has('aluno_id') ? route('alunos.area') : route('alunos.login') }}">
                    {{ session()->has('aluno_id') ? 'Minha área' : 'Entrar' }}
                </a>
                <a class="admin-link" href="{{ route('admin.dashboard') }}">Gestão</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer academy-footer">
        <img src="{{ asset('LOGO ACADEMIA VORTEX.png') }}" alt="VORTEX Fit">
        <p>VORTEX Academia - evolução real com acompanhamento profissional.</p>
    </footer>
</body>
</html>
