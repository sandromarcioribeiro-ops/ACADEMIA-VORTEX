@extends('layouts.academy', ['title' => 'Professores | VORTEX', 'description' => 'Cadastre e consulte os professores da VORTEX.'])

@section('content')
    <section class="academy-hero">
        <p class="section-kicker">Equipe VORTEX</p>
        <h1>Professores cadastrados de verdade, direto do banco.</h1>
        <p>Use o formulário para incluir um profissional. O cadastro aparecerá nesta página imediatamente.</p>
    </section>

    @include('professores._cadastro')
@endsection
