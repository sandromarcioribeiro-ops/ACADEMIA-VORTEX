@extends('layouts.academy', ['title' => 'Planos | VORTEX'])

@section('content')
    <section class="academy-hero centered-hero">
        <p class="section-kicker">Planos VORTEX</p>
        <h1>Seu ritmo. Seu plano. Sua evolução.</h1>
        <p>Escolha a experiência que acompanha a sua meta agora.</p>
    </section>

    <section class="academy-section">
        <div class="plan-showcase">
            @foreach ($planos as $plano)
                <article class="plan academy-plan {{ $plano['destaque'] ? 'featured' : '' }}">
                    @if ($plano['destaque']) <span class="plan-badge">Mais escolhido</span> @endif
                    <p class="plan-name">{{ $plano['nome'] }}</p>
                    <p class="plan-description">{{ $plano['descricao'] }}</p>
                    <h2>R$ {{ number_format($plano['preco'], 2, ',', '.') }}<span>/{{ $plano['periodicidade'] }}</span></h2>
                    <ul>
                        @foreach ($plano['beneficios'] as $beneficio)<li>{{ $beneficio }}</li>@endforeach
                    </ul>
                    <a class="button {{ $plano['destaque'] ? 'secondary' : 'primary' }}" href="{{ route('planos.show', $plano['id']) }}">Ver detalhes</a>
                </article>
            @endforeach
        </div>
        <p class="plan-note">Todos os planos possuem fidelidade mínima de 3 meses.</p>
    </section>
@endsection
