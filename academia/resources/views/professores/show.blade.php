@extends('layouts.academy', ['title' => $professor['nome'].' | VORTEX'])

@section('content')
    <section class="detail-hero">
        <img class="profile-photo detail-photo" src="{{ asset('images/professores/professor-'.$professor['id'].'.png') }}" alt="Retrato de {{ $professor['nome'] }}">
        <div>
            <a class="back-link" href="{{ route('professores.index') }}">Voltar para a equipe</a>
            <p class="section-kicker">{{ implode(' · ', $professor['especialidades']) }}</p>
            <h1>{{ $professor['nome'] }}</h1>
            <p>{{ $professor['biografia'] }}</p>
            <a class="button primary" href="{{ route('aulas.index') }}#agendar">Agendar aula com a equipe</a>
        </div>
    </section>

    <section class="academy-section compact-section">
        <p class="section-kicker">Agenda do professor</p>
        <h2>Próximas aulas cadastradas</h2>
        <div class="simple-list">
            @forelse ($aulas as $aula)
                <div><strong>{{ \Illuminate\Support\Carbon::parse($aula['data'])->format('d/m') }}</strong> {{ $aula['horario'] }} - {{ $aula['status'] }}</div>
            @empty
                <p>Nenhuma aula futura cadastrada para este professor.</p>
            @endforelse
        </div>
    </section>
@endsection
