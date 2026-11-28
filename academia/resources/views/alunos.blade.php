@extends('layouts.academy', ['title' => 'Cadastro de aluno | VORTEX'])

@section('content')
    <section class="student-registration" aria-labelledby="student-registration-title">
        @if (session('success'))
            <div class="student-registration__success" role="status" aria-live="polite">
                <span class="student-registration__success-icon" aria-hidden="true">✓</span>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="student-registration__intro">
            <p class="student-registration__eyebrow">Faça parte da VORTEX</p>
            <h1 id="student-registration-title">Seu próximo passo começa aqui.</h1>
            <p class="student-registration__description">
                Preencha seus dados e venha treinar com uma equipe pronta para ajudar você a evoluir.
            </p>
            <div class="student-registration__note">
                <span class="student-registration__note-icon" aria-hidden="true">✓</span>
                <p>Estamos prontos para acompanhar você em cada conquista.</p>
            </div>
            <div class="registration-switcher" aria-label="Alternar tipo de cadastro">
                <a class="is-active" href="{{ route('alunos.index') }}">Cadastro de alunos</a>
                <a href="{{ route('professores.index') }}#cadastro-professores">Cadastro de professores</a>
            </div>
        </div>

        <div class="student-registration__card">
            <div class="student-registration__card-heading">
                <p class="section-kicker">Novo cadastro</p>
                <h2>Cadastre seus dados</h2>
                <p>Todos os campos são obrigatórios.</p>
            </div>

            <form class="student-registration__form" action="{{ route('alunos.store') }}" method="POST" aria-label="Cadastro de aluno">
                @csrf
                <div class="student-registration__field">
                    <label for="aluno-nome">Aluno</label>
                    <input
                        id="aluno-nome"
                        name="nome"
                        type="text"
                        autocomplete="name"
                        placeholder="Seu nome completo"
                        value="{{ old('nome') }}"
                        @error('nome') aria-invalid="true" aria-describedby="aluno-nome-error" @enderror
                        required
                    >
                    @error('nome')
                        <p class="student-registration__error" id="aluno-nome-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="student-registration__field">
                    <label for="aluno-email">E-mail</label>
                    <input
                        id="aluno-email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="voce@exemplo.com"
                        value="{{ old('email') }}"
                        @error('email') aria-invalid="true" aria-describedby="aluno-email-error" @enderror
                        required
                    >
                    @error('email')
                        <p class="student-registration__error" id="aluno-email-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="student-registration__field">
                    <label for="aluno-telefone">Telefone</label>
                    <input
                        id="aluno-telefone"
                        name="telefone"
                        type="tel"
                        autocomplete="tel"
                        inputmode="tel"
                        placeholder="(11) 99999-9999"
                        value="{{ old('telefone') }}"
                        @error('telefone') aria-invalid="true" aria-describedby="aluno-telefone-error" @enderror
                        required
                    >
                    @error('telefone')
                        <p class="student-registration__error" id="aluno-telefone-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="student-registration__field">
                    <label for="aluno-senha">Senha</label>
                    <input
                        id="aluno-senha"
                        name="senha"
                        type="password"
                        autocomplete="new-password"
                        minlength="6"
                        maxlength="72"
                        placeholder="Mínimo de 6 caracteres"
                        @error('senha') aria-invalid="true" aria-describedby="aluno-senha-error" @enderror
                        required
                    >
                    @error('senha')
                        <p class="student-registration__error" id="aluno-senha-error">{{ $message }}</p>
                    @enderror
                </div>

                <button class="student-registration__submit" type="submit">Cadastrar aluno</button>
                <p class="student-registration__privacy">O e-mail será seu login. A senha será armazenada de forma protegida.</p>
            </form>
        </div>
    </section>

    <section class="registration-records" aria-labelledby="students-table-title">
        <div class="registration-records__heading">
            <div>
                <p class="section-kicker">Banco de dados</p>
                <h2 id="students-table-title">Alunos cadastrados</h2>
            </div>
            <strong>{{ $alunos->count() }} {{ $alunos->count() === 1 ? 'registro' : 'registros' }}</strong>
        </div>

        <div class="registration-table" role="region" aria-label="Tabela de alunos cadastrados" tabindex="0">
            <table>
                <thead>
                    <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th></tr>
                </thead>
                <tbody>
                    @forelse ($alunos as $aluno)
                        <tr>
                            <td>{{ $aluno->id }}</td>
                            <td>{{ $aluno->nome }}</td>
                            <td>{{ $aluno->email }}</td>
                            <td>{{ $aluno->telefone }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="registration-table__empty">Nenhum aluno cadastrado ainda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
