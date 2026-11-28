@extends('layouts.academy', ['title' => 'Gestão de '.$config['label'].' | VORTEX'])

@section('content')
    <section class="academy-section admin-section">
        <a class="back-link" href="{{ route('admin.dashboard') }}">Voltar para gestão</a>
        <div class="section-actions"><div><p class="section-kicker">Gestão JSON</p><h1>{{ $config['label'] }}</h1></div><a class="button primary" href="{{ route('admin.resources.create', $recurso) }}">Novo registro</a></div>
        @if (session('admin_success'))<div class="alert success-alert">{{ session('admin_success') }}</div>@endif
        @if (session('admin_error'))<div class="alert error-alert">{{ session('admin_error') }}</div>@endif
        <div class="admin-table">
            @forelse ($records as $record)
                <article>
                    <div>
                        <strong>{{ $record['nome'] ?? 'Aula #'.$record['id'] }}</strong>
                        <span>#{{ $record['id'] }} · {{ ($record['ativo'] ?? true) ? 'Ativo' : 'Inativo' }}</span>
                    </div>
                    <div class="record-actions">
                        <a href="{{ route('admin.resources.edit', [$recurso, $record['id']]) }}">Editar</a>
                        <form method="POST" action="{{ route('admin.resources.destroy', [$recurso, $record['id']]) }}">@csrf @method('DELETE')<button type="submit">Excluir</button></form>
                    </div>
                </article>
            @empty <p>Nenhum registro cadastrado.</p> @endforelse
        </div>
    </section>
@endsection
