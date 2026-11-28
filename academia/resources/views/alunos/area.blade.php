@extends('layouts.academy', ['title' => 'Minha área | VORTEX'])

@section('content')
    <section class="registration-records" aria-labelledby="student-area-title">
        <div class="registration-records__heading">
            <div>
                <p class="section-kicker">Área do aluno</p>
                <h1 id="student-area-title">Olá, {{ $aluno->nome }}!</h1>
                <p>Seu acesso foi validado no banco de dados.</p>
            </div>
            <form action="{{ route('alunos.logout') }}" method="POST">
                @csrf
                <button class="student-registration__submit" type="submit">Sair</button>
            </form>
        </div>

        <div class="registration-table" role="region" aria-label="Dados do aluno" tabindex="0">
            <table>
                <tbody>
                    <tr><th>Nome</th><td>{{ $aluno->nome }}</td></tr>
                    <tr><th>E-mail</th><td>{{ $aluno->email }}</td></tr>
                    <tr><th>Telefone</th><td>{{ $aluno->telefone }}</td></tr>
                </tbody>
            </table>
        </div>

        <section class="student-workouts" aria-labelledby="student-workouts-title">
            <div class="registration-records__heading">
                <div>
                    <p class="section-kicker">Ficha de exercícios</p>
                    <h2 id="student-workouts-title">Meus treinos</h2>
                    <p>Treinos ativos vinculados ao seu cadastro.</p>
                </div>
                <strong>{{ $aluno->treinos->count() }} {{ $aluno->treinos->count() === 1 ? 'exercício' : 'exercícios' }}</strong>
            </div>

            <div class="student-workouts__grid">
                @forelse ($aluno->treinos as $treino)
                    <article class="student-workout-card">
                        <div class="student-workout-card__heading">
                            <span>{{ $treino->dia_semana }}</span>
                            <strong>{{ $treino->series }} séries</strong>
                        </div>
                        <h3>{{ $treino->exercicio }}</h3>
                        <p class="student-workout-card__repetitions">{{ $treino->repeticoes }}</p>
                        @if ($treino->observacoes)
                            <p class="student-workout-card__notes">{{ $treino->observacoes }}</p>
                        @endif
                    </article>
                @empty
                    <div class="student-workouts__empty">
                        <strong>Nenhum treino cadastrado ainda.</strong>
                        <p>Quando a academia vincular exercícios ao seu cadastro, eles aparecerão aqui.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </section>
@endsection
