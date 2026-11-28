@extends('layouts.academy', ['title' => $plano['nome'].' | VORTEX'])

@section('content')
    <section class="detail-hero narrow-detail">
        <div>
            <a class="back-link" href="{{ route('planos.index') }}">Voltar para os planos</a>
            <p class="section-kicker">Plano {{ $plano['nome'] }}</p>
            <h1>R$ {{ number_format($plano['preco'], 2, ',', '.') }} <small>/{{ $plano['periodicidade'] }}</small></h1>
            <p>{{ $plano['descricao'] }}</p>
            <ul class="benefit-list">@foreach ($plano['beneficios'] as $beneficio)<li>{{ $beneficio }}</li>@endforeach</ul>
            <a class="button primary" href="{{ route('aulas.index') }}#agendar">Começar na VORTEX</a>
        </div>
    </section>
@endsection
