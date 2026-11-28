@extends('layouts.academy', ['title' => $modalidade['nome'].' | VORTEX'])

@section('content')
    <section class="detail-hero narrow-detail">
        <div>
            <a class="back-link" href="{{ route('modalidades.index') }}">Voltar para modalidades</a>
            <span class="icon large-icon">{{ $modalidade['icone'] }}</span>
            <p class="section-kicker">Modalidade VORTEX</p>
            <h1>{{ $modalidade['nome'] }}</h1>
            <p>{{ $modalidade['detalhes'] }}</p>
            <a class="button primary" href="{{ route('aulas.index') }}#agendar">Reservar uma aula</a>
        </div>
    </section>
    <section class="academy-section compact-section">
        <p class="section-kicker">Aulas relacionadas</p>
        <div class="simple-list">
            @forelse ($aulas as $aula)<div><strong>{{ \Illuminate\Support\Carbon::parse($aula['data'])->format('d/m') }}</strong> {{ $aula['horario'] }} - {{ $aula['status'] }}</div>@empty <p>Nenhuma aula cadastrada no momento.</p> @endforelse
        </div>
    </section>
@endsection
