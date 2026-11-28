@extends('layouts.academy', ['title' => 'Gestão acadêmica | VORTEX'])

@section('content')
    <section class="academy-hero admin-hero">
        <p class="section-kicker">Ambiente de demonstração</p>
        <h1>Gestão da VORTEX com dados em JSON.</h1>
        <p>Cadastre, edite ou exclua registros sem banco de dados. As regras de validação e os relacionamentos continuam protegidos.</p>
    </section>
    <section class="academy-section">
        <div class="metrics-grid">
            @foreach ($summary as $label => $value)<article><strong>{{ $value }}</strong><span>{{ $label }}</span></article>@endforeach
        </div>
        <div class="admin-resource-grid">
            @foreach (['professores' => 'Professores', 'planos' => 'Planos', 'modalidades' => 'Modalidades', 'aulas' => 'Aulas'] as $resource => $label)
                <a href="{{ route('admin.resources.index', $resource) }}"><span>Gerenciar</span><strong>{{ $label }}</strong><small>CRUD com JSON</small></a>
            @endforeach
        </div>
    </section>
@endsection
