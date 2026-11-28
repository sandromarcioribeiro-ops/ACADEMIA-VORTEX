@extends('layouts.academy', ['title' => 'Modalidades | VORTEX'])

@section('content')
    <section class="academy-hero">
        <p class="section-kicker">Modalidades</p>
        <h1>Mais maneiras de se sentir forte.</h1>
        <p>Treinos que respeitam seu momento e levam você para o próximo nível.</p>
    </section>
    <section class="academy-section">
        <div class="modality-showcase">
            @foreach ($modalidades as $modalidade)
                <article class="modality academy-modality">
                    <span class="icon">{{ $modalidade['icone'] }}</span>
                    <h2>{{ $modalidade['nome'] }}</h2>
                    <p>{{ $modalidade['descricao'] }}</p>
                    <a class="text-link" href="{{ route('modalidades.show', $modalidade['id']) }}">Explorar modalidade</a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
