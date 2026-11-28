@extends('layouts.academy', ['title' => 'Login do aluno | VORTEX'])

@section('content')
    <section class="student-registration" aria-labelledby="student-login-title">
        <div class="student-registration__intro">
            <p class="student-registration__eyebrow">Área do aluno</p>
            <h1 id="student-login-title">Acesse com seu e-mail e senha.</h1>
            <p class="student-registration__description">
                Use os mesmos dados informados no cadastro para entrar na sua área.
            </p>
            <div class="registration-switcher">
                <a href="{{ route('alunos.index') }}">Criar cadastro</a>
                <a class="is-active" href="{{ route('alunos.login') }}">Já sou aluno</a>
            </div>
        </div>

        <div class="student-registration__card">
            @if (session('success'))
                <div class="student-registration__success" role="status"><p>{{ session('success') }}</p></div>
            @endif
            @if (session('error'))
                <div class="student-registration__error" role="alert"><p>{{ session('error') }}</p></div>
            @endif

            <div class="student-registration__card-heading">
                <p class="section-kicker">Login</p>
                <h2>Entrar na minha área</h2>
                <p>O e-mail é o seu login.</p>
            </div>

            <form class="student-registration__form" action="{{ route('alunos.login.store') }}" method="POST" aria-label="Login do aluno">
                @csrf
                <div class="student-registration__field">
                    <label for="login-email">E-mail</label>
                    <input id="login-email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required autofocus>
                    @error('email')<p class="student-registration__error">{{ $message }}</p>@enderror
                </div>

                <div class="student-registration__field">
                    <label for="login-senha">Senha</label>
                    <input id="login-senha" name="senha" type="password" autocomplete="current-password" required>
                    @error('senha')<p class="student-registration__error">{{ $message }}</p>@enderror
                </div>

                <button class="student-registration__submit" type="submit">Entrar</button>
            </form>
        </div>
    </section>
@endsection
